@extends('layouts.app')

@section('title', 'My Orders - PageTurner')

@section('header')
    <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
@endsection

@section('content')
    @forelse($orders as $order)
        <div class="bg-white rounded-lg shadow mb-4 p-6">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h3 class="text-lg font-semibold">Order #{{ $order->id }}</h3>
                    <p class="text-gray-600 text-sm">{{ $order->created_at->format('M d, Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-indigo-600">${{ number_format($order->total_amount, 2) }}</p>
                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                        {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                        {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $order->status === 'processing' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>

            <div class="border-t pt-4">
                <p class="text-gray-700 mb-2"><strong>Items:</strong></p>
                <ul class="space-y-2">
                    @foreach($order->orderItems as $item)
                        <li class="flex justify-between text-gray-600">
                            <span>{{ $item->book->title }} (x{{ $item->quantity }})</span>
                            <span>${{ number_format($item->subtotal, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="mt-4 flex justify-end">
                <a href="{{ route('orders.show', $order) }}" 
                   class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700 transition">
                    View Details
                </a>
            </div>
        </div>
    @empty
        <x-alert type="info">
            You haven't placed any orders yet.
        </x-alert>
    @endforelse

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endsection