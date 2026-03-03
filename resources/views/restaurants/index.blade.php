@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Restaurants</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($restaurants as $restaurant)
        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow">
            <img src="{{ $restaurant->image_url ?? 'https://via.placeholder.com/400x250' }}" alt="{{ $restaurant->name }}" class="w-full h-48 object-cover">
            <div class="p-4">
                <h2 class="text-xl font-semibold mb-2">{{ $restaurant->name }}</h2>
                <p class="text-gray-600 text-sm mb-2">{{ Str::limit($restaurant->description, 100) }}</p>
                <p class="text-gray-500 text-sm mb-3">{{ $restaurant->address }}</p>
                <div class="flex justify-between items-center">
                    <a href="{{ route('restaurants.show', $restaurant->id) }}" class="text-blue-600 hover:underline">View Menu</a>
                    <span class="text-sm text-gray-500">{{ $restaurant->menus->count() }} items</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
