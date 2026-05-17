@extends('layouts.app')

@section('title', 'Shopping Cart - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">Shopping Cart</h1>
@endsection

@section('content')
    @if($cartItems->isEmpty())
        <div class="text-center py-12">
            <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <h3 class="mt-4 text-xl font-semibold text-gray-900">Your cart is empty</h3>
            <p class="mt-2 text-gray-600">Start adding some books to your cart!</p>
            <a href="{{ route('books.index') }}" class="mt-6 inline-block bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition">
                Browse Books
            </a>
        </div>
    @else
        <div class="grid md:grid-cols-3 gap-6">
            <!-- Cart Items -->
            <div class="md:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <!-- Book Image -->
                            <div class="flex-shrink-0 w-24 h-32 bg-gray-200 rounded overflow-hidden">
                                @if($item->book->cover_image)
                                    <img src="{{ asset('storage/' . $item->book->cover_image) }}" 
                                         alt="{{ $item->book->title }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="flex items-center justify-center h-full">
                                        <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                        </svg>
                                    </div>
                                @endif
                            </div>

                            <!-- Book Details -->
                            <div class="ml-6 flex-1">
                                <h3 class="text-lg font-semibold text-gray-800">
                                    <a href="{{ route('books.show', $item->book) }}" class="hover:text-indigo-600">
                                        {{ $item->book->title }}
                                    </a>
                                </h3>
                                <p class="text-gray-600">by {{ $item->book->author }}</p>
                                <p class="text-indigo-600 font-bold mt-2">${{ number_format($item->book->price, 2) }}</p>

                                <!-- Stock Info -->
                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $item->book->stock_quantity }} available
                                </p>
                            </div>

                            <!-- Quantity & Actions -->
                            <div class="text-right">
                                <form action="{{ route('cart.update', $item) }}" method="POST" class="inline-block mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center space-x-2">
                                        <label class="text-sm text-gray-600">Qty:</label>
                                        <input type="number" 
                                               name="quantity" 
                                               value="{{ $item->quantity }}" 
                                               min="1" 
                                               max="{{ $item->book->stock_quantity }}"
                                               class="w-16 border-gray-300 rounded-md text-center"
                                               onchange="this.form.submit()">
                                    </div>
                                </form>

                                <p class="text-xl font-bold text-gray-900 mb-3">
                                    ${{ number_format($item->subtotal, 2) }}
                                </p>

                                <form action="{{ route('cart.remove', $item) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm font-medium">
                                        <svg class="w-4 h-4 inline-block mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                        Remove
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary -->
            <div class="md:col-span-1">
                <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                    <h2 class="text-xl font-bold mb-4">Order Summary</h2>

                    <div class="space-y-3 mb-4">
                        <div class="flex justify-between text-gray-600">
                            <span>Subtotal:</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Shipping:</span>
                            <span class="text-green-600">FREE</span>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <span>Tax:</span>
                            <span>${{ number_format($total * 0.1, 2) }}</span>
                        </div>
                    </div>

                    <div class="border-t pt-4 mb-6">
                        <div class="flex justify-between text-xl font-bold">
                            <span>Total:</span>
                            <span class="text-indigo-600">${{ number_format($total * 1.1, 2) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('cart.checkout') }}" class="block w-full bg-gradient-to-r from-indigo-600 to-purple-600 text-white py-3 rounded-lg font-semibold text-center hover:from-indigo-700 hover:to-purple-700 transition shadow-lg">
                        Proceed to Checkout
                        <svg class="w-5 h-5 inline-block ml-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </a>

                    <a href="{{ route('books.index') }}" class="block text-center mt-4 text-indigo-600 hover:text-indigo-800 font-medium">
                        Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @endif
@endsection