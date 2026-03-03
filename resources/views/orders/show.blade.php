@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <div class="text-center mb-6">
            <h1 class="text-2xl font-bold mb-2">Order Confirmation</h1>
            <div class="inline-block px-3 py-1 rounded-full text-sm font-medium 
                @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                @elseif($order->status === 'completed') bg-green-100 text-green-800
                @else bg-gray-100 text-gray-800 @endif">
                {{ ucfirst($order->status) }}
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-lg font-semibold mb-3">Customer Information</h2>
            <div class="space-y-2">
                <p><strong>Name:</strong> {{ $order->customer_name }}</p>
                <p><strong>Email:</strong> {{ $order->customer_email }}</p>
                <p><strong>Phone:</strong> {{ $order->customer_phone }}</p>
            </div>
        </div>

        <div class="mb-6">
            <h2 class="text-lg font-semibold mb-3">Order Details</h2>
            <div class="space-y-4">
                @foreach($order->items as $item)
                <div class="flex justify-between items-center border-b pb-2">
                    <div>
                        <p class="font-medium">{{ $item->menu->name }}</p>
                        <p class="text-sm text-gray-500">${{ number_format($item->menu->price, 2) }} × {{ $item->quantity }}</p>
                    </div>
                    <span class="font-semibold">${{ number_format($item->price, 2) }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <div class="border-t pt-4">
            <div class="flex justify-between items-center">
                <span class="text-lg font-semibold">Total:</span>
                <span class="text-xl font-bold">${{ number_format($order->total_amount, 2) }}</span>
            </div>
        </div>

        <div class="mt-6 text-center">
            <p class="text-gray-600 mb-4">Thank you for your order! We'll contact you shortly to confirm.</p>
            <a href="{{ route('restaurants.index') }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Back to Restaurants</a>
        </div>
    </div>
</div>
@endsection
