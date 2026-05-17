<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\ImportLog;
use App\Models\ExportLog;
use App\Imports\BooksImport;
use App\Exports\BooksExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ImportExportController extends Controller
{
    // Show import/export dashboard
    public function index()
    {
        $importLogs = ImportLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        $exportLogs = ExportLog::with('user')
            ->latest()
            ->take(10)
            ->get();

        $categories = Category::all();

        return view('admin.import-export.index', compact('importLogs', 'exportLogs', 'categories'));
    }

    // Download import template
    public function downloadTemplate()
    {
        $templateData = [
            ['isbn' => '978-0-123456-47-2', 'title' => 'Sample Book', 'author' => 'John Doe', 'category' => 'Fiction', 'price' => 19.99, 'stock_quantity' => 50, 'description' => 'Sample description'],
        ];

        return Excel::download(new class($templateData) implements 
            \Maatwebsite\Excel\Concerns\FromArray, 
            \Maatwebsite\Excel\Concerns\WithHeadings 
        {
            protected $data;

            public function __construct($data)
            {
                $this->data = $data;
            }

            public function array(): array
            {
                return $this->data;
            }

            public function headings(): array
            {
                return ['isbn', 'title', 'author', 'category', 'price', 'stock_quantity', 'description'];
            }
        }, 'books_import_template.xlsx');
    }

    // Import books
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,csv,xls|max:10240', // 10MB max
        ]);

        // Create import log
        $importLog = ImportLog::create([
            'user_id' => auth()->id(),
            'filename' => $request->file('file')->getClientOriginalName(),
            'type' => 'books',
            'status' => 'processing',
            'started_at' => now(),
        ]);

        try {
            $import = new BooksImport($importLog);
            
            Excel::import($import, $request->file('file'));

            // Update import log
            $importLog->update([
                'total_rows' => $import->getSuccessCount() + $import->getFailureCount(),
                'successful_rows' => $import->getSuccessCount(),
                'failed_rows' => $import->getFailureCount(),
                'errors' => $import->getErrors(),
                'status' => 'completed',
                'completed_at' => now(),
            ]);

            return back()->with('success', "Import completed! {$import->getSuccessCount()} books imported successfully, {$import->getFailureCount()} failed.");
        } catch (\Exception $e) {
            $importLog->update([
                'status' => 'failed',
                'errors' => [$e->getMessage()],
                'completed_at' => now(),
            ]);

            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    // Export books
    public function export(Request $request)
    {
        $filters = $request->only(['category_id', 'min_price', 'max_price', 'min_stock']);
        $format = $request->input('format', 'xlsx');

        // Create export log
        $exportLog = ExportLog::create([
            'user_id' => auth()->id(),
            'type' => 'books',
            'format' => $format,
            'filters' => $filters,
            'status' => 'processing',
            'started_at' => now(),
        ]);

        try {
            $export = new BooksExport($filters);
            $filename = 'books_export_' . now()->format('Y-m-d_His') . '.' . $format;

            $exportLog->update([
                'status' => 'completed',
                'file_path' => $filename,
                'completed_at' => now(),
            ]);

            return Excel::download($export, $filename);
        } catch (\Exception $e) {
            $exportLog->update([
                'status' => 'failed',
                'completed_at' => now(),
            ]);

            return back()->with('error', 'Export failed: ' . $e->getMessage());
        }
    }
}