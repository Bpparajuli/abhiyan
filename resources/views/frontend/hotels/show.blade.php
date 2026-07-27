@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $hotel->featured_image_url }}" class="w-full h-96 object-cover">
                <div class="p-6">
                    <div class="text-yellow-500 text-lg mb-2">{!! $hotel->star_display !!}</div>
                    <h1 class="text-3xl font-bold mb-4">{{ $hotel->name }}</h1>
                    <p class="text-gray-600 mb-4">{{ $hotel->address }}, {{ $hotel->city }}, {{ $hotel->country }}</p>
                    <p class="text-gray-700 leading-relaxed">{{ $hotel->description }}</p>

                    @if ($hotel->amenities)
                        <div class="mt-6">
                            <h3 class="text-lg font-semibold mb-3">Amenities</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($hotel->amenities as $amenity)
                                    <span class="px-3 py-1 bg-gray-100 rounded-full text-sm">{{ $amenity }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 pt-6 border-t">
                        <div class="flex justify-between items-center">
                            <div>
                                <span
                                    class="text-3xl font-bold text-indigo-600">${{ number_format($hotel->base_price_per_night) }}</span>
                                <span class="text-gray-500">/ night</span>
                            </div>
                            <button onclick="addToCart('hotel', {{ $hotel->id }})"
                                class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">
                                Add to Cart - Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
