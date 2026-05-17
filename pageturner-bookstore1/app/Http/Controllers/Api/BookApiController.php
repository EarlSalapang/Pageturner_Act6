<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // Filtering
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                  ->orWhere('author', 'like', "%{$request->search}%");
            });
        }

        // Pagination
        $books = $query->paginate(20);

        return response()->json([
            'data' => $books->items(),
            'meta' => [
                'total' => $books->total(),
                'per_page' => $books->perPage(),
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
            ],
        ], 200, [
            'X-RateLimit-Limit' => 30,
            'X-RateLimit-Remaining' => 29, // This would be calculated
        ]);
    }

    public function show(Book $book)
    {
        return response()->json([
            'data' => $book->load('category', 'reviews'),
        ]);
    }

    public function categories()
    {
        $categories = Category::withCount('books')->get();
        
        return response()->json([
            'data' => $categories,
        ]);
    }
}