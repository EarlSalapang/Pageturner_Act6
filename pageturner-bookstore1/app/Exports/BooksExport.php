<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class BooksExport implements FromQuery, WithHeadings, WithMapping, WithChunkReading, ShouldAutoSize
{
    protected $filters;

    public function __construct($filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Book::with('category');

        // Apply filters
        if (isset($this->filters['category_id'])) {
            $query->where('category_id', $this->filters['category_id']);
        }

        if (isset($this->filters['min_price'])) {
            $query->where('price', '>=', $this->filters['min_price']);
        }

        if (isset($this->filters['max_price'])) {
            $query->where('price', '<=', $this->filters['max_price']);
        }

        if (isset($this->filters['min_stock'])) {
            $query->where('stock_quantity', '>=', $this->filters['min_stock']);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            'ISBN',
            'Title',
            'Author',
            'Category',
            'Price',
            'Stock Quantity',
            'Description',
            'Created At',
        ];
    }

    public function map($book): array
    {
        return [
            $book->isbn,
            $book->title,
            $book->author,
            $book->category->name,
            $book->price,
            $book->stock_quantity,
            $book->description,
            $book->created_at->format('Y-m-d H:i:s'),
        ];
    }

    public function chunkSize(): int
    {
        return 1000;
    }
}