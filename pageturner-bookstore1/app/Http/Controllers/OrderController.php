<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Book;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with('orderItems.book')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.book_id' => 'required|exists:books,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $totalAmount = 0;
        $orderItems = [];

        foreach ($validated['items'] as $item) {
            $book = Book::findOrFail($item['book_id']);
            
            // Check stock
            if ($book->stock_quantity < $item['quantity']) {
                return back()->with('error', "Insufficient stock for {$book->title}");
            }

            $subtotal = $book->price * $item['quantity'];
            $totalAmount += $subtotal;

            $orderItems[] = [
                'book_id' => $book->id,
                'quantity' => $item['quantity'],
                'unit_price' => $book->price,
            ];
        }

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'total_amount' => $totalAmount,
            'status' => 'pending',
        ]);

        // Create order items and update stock
        foreach ($orderItems as $item) {
            $order->orderItems()->create($item);
            
            $book = Book::find($item['book_id']);
            $book->decrement('stock_quantity', $item['quantity']);
        }

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed successfully!');
    }

    public function show(Order $order)
    {
        $this->authorize('view', $order);
        // Ensure user can only view their own orders (unless admin)
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $order->load(['orderItems.book', 'user']);

        return view('orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize('updateStatus', $order);
        
        // Only admin can update order status
        if (!auth()->user()->isAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $oldStatus = $order->status;

        $order->update($validated);

        // Send notification to customer
        $order->user->notify(new \App\Notifications\OrderStatusChangedNotification($order, $oldStatus));

        return back()->with('success', 'Order status updated successfully!');
    }
}