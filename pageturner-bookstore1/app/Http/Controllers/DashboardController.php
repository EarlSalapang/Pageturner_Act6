<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Category;
use App\Models\Order;
use App\Models\Review;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function admin()
    {
        // Only admins can access
        if (!auth()->user()->isAdmin()) {
            abort(403, 'Unauthorized access');
        }

        $stats = [
            'total_users' => User::count(),
            'total_books' => Book::count(),
            'total_categories' => Category::count(),
            'total_orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'processing_orders' => Order::where('status', 'processing')->count(),
            'completed_orders' => Order::where('status', 'completed')->count(),
            'cancelled_orders' => Order::where('status', 'cancelled')->count(),
        ];

        $recent_orders = Order::with(['user', 'orderItems'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        $recent_reviews = Review::with(['user', 'book'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $low_stock_books = Book::where('stock_quantity', '<', 5)
            ->orderBy('stock_quantity', 'asc')
            ->take(5)
            ->get();

        return view('dashboard.admin', compact('stats', 'recent_orders', 'recent_reviews', 'low_stock_books'));
    }

    public function customer()
    {
        $user = auth()->user();

        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->where('status', 'pending')->count(),
            'completed_orders' => $user->orders()->where('status', 'completed')->count(),
            'total_reviews' => $user->reviews()->count(),
        ];

        $recent_orders = $user->orders()
            ->with('orderItems.book')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $recent_reviews = $user->reviews()
            ->with('book')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        $purchased_books = $user->orders()
            ->where('status', '!=', 'cancelled')
            ->with('orderItems.book')
            ->get()
            ->pluck('orderItems')
            ->flatten()
            ->pluck('book')
            ->unique('id')
            ->take(6);

        return view('dashboard.customer', compact('user', 'stats', 'recent_orders', 'recent_reviews', 'purchased_books'));
    }
}