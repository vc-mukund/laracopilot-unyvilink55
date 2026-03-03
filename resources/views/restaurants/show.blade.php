@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="md:flex">
            <div class="md:w-1/3">
                <img src="{{ $restaurant->image_url ?? 'https://via.placeholder.com/400x300' }}" alt="{{ $restaurant->name }}" class="w-full h-64 md:h-full object-cover">
            </div>
            <div class="md:w-2/3 p-6">
                <h1 class="text-3xl font-bold mb-2">{{ $restaurant->name }}</h1>
                <p class="text-gray-600 mb-4">{{ $restaurant->description }}</p>
                <div class="mb-4">
                    <p class="text-gray-500">{{ $restaurant->address }}</p>
                    <p class="text-gray-500">{{ $restaurant->phone }}</p>
                </div>
                <a href="{{ route('menu.index', $restaurant->id) }}" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">View Full Menu</a>
            </div>
        </div>
    </div>
    
    <div class="mt-8">
        <h2 class="text-2xl font-bold mb-4">Popular Items</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($restaurant->menus->take(6) as $menu)
            <div class="bg-white rounded-lg shadow p-4">
                <img src="{{ $menu->image_url ?? 'https://via.placeholder.com/300x200' }}" alt="{{ $menu->name }}" class="w-full h-32 object-cover rounded mb-3">
                <h3 class="font-semibold mb-1">{{ $menu->name }}</h3>
                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($menu->description, 80) }}</p>
                <p class="text-lg font-bold">${{ number_format($menu->price, 2) }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
