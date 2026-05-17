@extends('layouts.app')

@section('title', 'Order #' . $order->id . ' - PageTurner')

@section('header')
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->id }}</h1>
        <span class="px-4 py-2 rounded-full text-lg font-medium
            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
            {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
            {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
            {{ ucfirst($order->status) }}
        </span>
    </div>
@endsection

@section('content')
    <div class="grid md:grid-cols-3 gap-6">
        <!-- Order Details -->
        <div class="md:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-xl font-semibold mb-4">Order Items</h2>
                
                @foreach($order->orderItems as $item)
                    <div class="flex items-center border-b py-4 last:border-b-0">
                        <div class="flex-shrink-0 w-20 h-20 bg-gray-200 rounded">
                            @if($item->book->cover_image)
                                <img src="{{ asset('storage/' . $item->book->cover_image) }}" 
                                     alt="{{ $item->book->title }}"
                                     class="w-full h-full object-cover rounded">
                            @endif
                        </div>
                        <div class="ml-4 flex-1">
                            <h3 class="font-semibold text-gray-800">{{ $item->book->title }}</h3>
                            <p class="text-gray-600 text-sm">by {{ $item->book->author }}</p>
                            <p class="text-gray-600 text-sm">Quantity: {{ $item->quantity }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-gray-600">${{ number_format($item->unit_price, 2) }} each</p>
                            <p class="font-bold text-indigo-600">${{ number_format($item->subtotal, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        {{-- Shipping Address Section --}}
        @if($order->shipping_address)
            <div class="bg-white rounded-lg shadow-md p-6 mb-6">
                <h2 class="text-xl font-bold mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-2 text-indigo-600" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/>
                    </svg>
                    Delivery Address
                </h2>
                <div class="bg-gray-50 rounded-lg p-4">
                    <p class="text-gray-800 leading-relaxed">{{ $order->shipping_address }}</p>
                </div>
            </div>
        @endif

        <!-- Order Summary -->
        <div class="md:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
                
                <div class="space-y-2 mb-4">
                    <div class="flex justify-between text-gray-600">
                        <span>Order Date:</span>
                        <span>{{ $order->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Customer:</span>
                        <span>{{ $order->user->name }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Items:</span>
                        <span>{{ $order->orderItems->sum('quantity') }}</span>
                    </div>
                </div>

                <div class="border-t pt-4">
                    <div class="flex justify-between text-xl font-bold">
                        <span>Total:</span>
                        <span class="text-indigo-600">${{ number_format($order->total_amount, 2) }}</span>
                    </div>
                </div>

                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="mt-6 pt-6 border-t">
                            <h3 class="font-semibold mb-3">Update Status</h3>
                            <form action="{{ route('orders.updateStatus', $order) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                
                                <select name="status" class="w-full border-gray-300 rounded-md shadow-sm mb-3">
                                    <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                    <option value="completed" {{ $order->status === 'completed' ? 'selected' : '' }}>Completed</option>
                                    <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                </select>
                                
                                <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700 transition">
                                    Update Status
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>

    <div class="mt-6">
        <a href="{{ route('orders.index') }}" class="text-indigo-600 hover:underline">
            ← Back to My Orders
        </a>
    </div>
@endsection