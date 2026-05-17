<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;
use Maatwebsite\Excel\Validators\Failure;

class BooksImport implements 
    ToModel, 
    WithHeadingRow, 
    WithValidation, 
    WithBatchInserts, 
    WithChunkReading,
    SkipsOnFailure
{
    use SkipsFailures;

    protected $importLog;
    protected $successCount = 0;
    protected $failureCount = 0;
    protected $errors = [];

    public function __construct(ImportLog $importLog)
    {
        $this->importLog = $importLog;
    }

    public function model(array $row)
    {
        // Find category by name
        $category = Category::where('name', $row['category'])->first();

        if (!$category) {
            $this->failureCount++;
            $this->errors[] = "Row with ISBN {$row['isbn']}: Category '{$row['category']}' not found";
            return null;
        }

        // Check for duplicate ISBN
        $existingBook = Book::where('isbn', $row['isbn'])->first();
        
        if ($existingBook) {
            // Update existing book
            $existingBook->update([
                'category_id' => $category->id,
                'title' => $row['title'],
                'author' => $row['author'],
                'price' => $row['price'],
                'stock_quantity' => $row['stock_quantity'],
                'description' => $row['description'] ?? null,
            ]);
            
            $this->successCount++;
            return null; // Don't create new model
        }

        $this->successCount++;

        return new Book([
            'category_id' => $category->id,
            'isbn' => $row['isbn'],
            'title' => $row['title'],
            'author' => $row['author'],
            'price' => $row['price'],
            'stock_quantity' => $row['stock_quantity'],
            'description' => $row['description'] ?? null,
        ]);
    }

    public function rules(): array
    {
        return [
            'isbn' => 'required|string|max:20',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'price' => 'required|numeric|min:0|max:9999.99',
            'stock_quantity' => 'required|integer|min:0',
            'category' => 'required|string',
            'description' => 'nullable|string',
        ];
    }

    public function customValidationMessages()
    {
        return [
            'isbn.required' => 'ISBN is required',
            'price.max' => 'Price cannot exceed 9999.99',
            'stock_quantity.min' => 'Stock quantity cannot be negative',
        ];
    }

    public function batchSize(): int
    {
        return 1000;
    }

    public function chunkSize(): int
    {
        return 1000;
    }

    public function onFailure(Failure ...$failures)
    {
        foreach ($failures as $failure) {
            $this->failureCount++;
            $this->errors[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
        }
    }

    public function getSuccessCount()
    {
        return $this->successCount;
    }

    public function getFailureCount()
    {
        return $this->failureCount;
    }

    public function getErrors()
    {
        return $this->errors;
    }
}