@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ content('hotels.title') }}</h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($hotels as $hotel)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="{{ $hotel->featured_image_url }}" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <div class="text-yellow-500 text-sm mb-1">{!! $hotel->star_display !!}</div>
                            <h2 class="text-xl font-semibold mb-2">{{ $hotel->name }}</h2>
                            <p class="text-gray-600 text-sm mb-2">{{ $hotel->city }}, {{ $hotel->country }}</p>
                            <p class="text-gray-700 text-sm mb-4">{{ Str::limit($hotel->description, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-2xl font-bold text-indigo-600">${{ number_format($hotel->base_price_per_night) }}</span>
                                <span class="text-gray-500 text-sm">/ night</span>
                                <a href="{{ route('hotels.show', $hotel->slug) }}"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $hotels->links() }}</div>
        </div>
    </div>
@endsection
