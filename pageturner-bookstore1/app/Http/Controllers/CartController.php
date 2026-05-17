<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Book;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = auth()->user()->cartItems()->with('book')->get();
        $total = $cartItems->sum('subtotal');

        return view('cart.index', compact('cartItems', 'total'));
    }

    public function add(Request $request, Book $book)
    {
        // Check email verification
        if (!auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Please verify your email before adding items to cart.');
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $book->stock_quantity,
        ]);

        if ($book->stock_quantity < $validated['quantity']) {
            return back()->with('error', 'Insufficient stock available.');
        }

        $cartItem = CartItem::where('user_id', auth()->id())
            ->where('book_id', $book->id)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $validated['quantity'];
            
            if ($newQuantity > $book->stock_quantity) {
                return back()->with('error', 'Cannot add more than available stock.');
            }

            $cartItem->update(['quantity' => $newQuantity]);
            $message = 'Cart updated successfully!';
        } else {
            CartItem::create([
                'user_id' => auth()->id(),
                'book_id' => $book->id,
                'quantity' => $validated['quantity'],
            ]);
            $message = 'Book added to cart!';
        }

        return back()->with('success', $message);
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $cartItem->book->stock_quantity,
        ]);

        $cartItem->update($validated);

        return back()->with('success', 'Cart updated!');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item removed from cart!');
    }

    public function showCheckout()
    {
        // Check email verification
        if (!auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Please verify your email before placing an order.');
        }

        $cartItems = auth()->user()->cartItems()->with('book')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        foreach ($cartItems as $item) {
            if ($item->book->stock_quantity < $item->quantity) {
                return redirect()->route('cart.index')
                    ->with('error', "Insufficient stock for {$item->book->title}");
            }
        }

        $total = $cartItems->sum('subtotal');

        return view('cart.checkout', compact('cartItems', 'total'));
    }

    public function processCheckout(Request $request)
    {
        // Check email verification
        if (!auth()->user()->hasVerifiedEmail()) {
            return redirect()->route('verification.notice')
                ->with('error', 'Please verify your email before placing an order.');
        }

        $validated = $request->validate([
            'shipping_address' => 'required|string|min:10|max:500',
        ]);

        $cartItems = auth()->user()->cartItems()->with('book')->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        foreach ($cartItems as $item) {
            if ($item->book->stock_quantity < $item->quantity) {
                return back()->withInput()->with('error', "Insufficient stock for {$item->book->title}");
            }
        }

        DB::beginTransaction();

        try {
            $totalAmount = $cartItems->sum('subtotal');

            $order = Order::create([
                'user_id' => auth()->id(),
                'total_amount' => $totalAmount,
                'status' => 'pending',
                'shipping_address' => $validated['shipping_address'],
            ]);

            foreach ($cartItems as $item) {
                $order->orderItems()->create([
                    'book_id' => $item->book_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->book->price,
                ]);

                $item->book->decrement('stock_quantity', $item->quantity);
            }

            auth()->user()->cartItems()->delete();

            DB::commit();

            return redirect()->route('orders.show', $order)
                ->with('success', 'Order placed successfully!');
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}