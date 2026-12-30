@extends('layouts.app')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $transport->featured_image_url }}" alt="{{ $transport->name }}"
                    class="w-full h-72 object-cover">
                @if (count($transport->gallery_image_urls))
                    <div class="grid grid-cols-3 md:grid-cols-5 gap-2 p-3 bg-gray-50">
                        @foreach ($transport->gallery_image_urls as $image)
                            <img src="{{ $image }}" alt="{{ $transport->name }}"
                                class="w-full h-20 object-cover rounded" loading="lazy">
                        @endforeach
                    </div>
                @endif
                <div class="p-6">
                    <div class="mb-4">
                        <span
                            class="px-2 py-1 text-xs rounded-full capitalize 
                        @if ($transport->type == 'bus') bg-blue-100 text-blue-800
                        @elseif($transport->type == 'train') bg-green-100 text-green-800
                        @else bg-gray-100 text-gray-800 @endif">
                            {{ $transport->type }}
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold mb-2">{{ $transport->name }}</h1>
                    <p class="text-gray-600 mb-6">{{ $transport->company_name ?? '' }}</p>

                    <div class="flex justify-between items-center bg-gray-50 p-4 rounded-lg mb-6">
                        <div class="text-center">
                            <div class="text-sm text-gray-500">Departure</div>
                            <div class="font-semibold text-lg">{{ $transport->from_location }}</div>
                        </div>
                        <div class="text-center">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                            </svg>
                            @if ($transport->duration_hours)
                                <div class="text-xs text-gray-500">{{ $transport->duration_hours }} hours</div>
                            @endif
                        </div>
                        <div class="text-center">
                            <div class="text-sm text-gray-500">Arrival</div>
                            <div class="font-semibold text-lg">{{ $transport->to_location }}</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <h3 class="font-semibold mb-2">Trip Details</h3>
                            <ul class="space-y-2 text-gray-600">
                                @if ($transport->distance_km)
                                    <li>📏 Distance: {{ $transport->distance_km }} km</li>
                                @endif
                                @if ($transport->capacity)
                                    <li>👥 Capacity: {{ $transport->capacity }} seats</li>
                                @endif
                                @if ($transport->departure_times && count($transport->departure_times) > 0)
                                    <li>⏰ Departure Times: {{ implode(', ', $transport->departure_times) }}</li>
                                @endif
                            </ul>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2">Amenities</h3>
                            <div class="flex flex-wrap gap-2">
                                @if ($transport->amenities)
                                    @foreach ($transport->amenities as $amenity)
                                        <span class="px-2 py-1 bg-gray-100 rounded-full text-sm">{{ $amenity }}</span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">No amenities listed</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="border-t pt-6">
                        <div class="flex justify-between items-center">
                            <div>
                                <span class="text-gray-500">Price per person</span>
                                <div class="text-3xl font-bold text-brand-accent">
                                    ${{ number_format($transport->price_per_person) }}</div>
                            </div>
                            @if ($transport->private_price)
                                <div class="text-right">
                                    <span class="text-gray-500">Private booking</span>
                                    <div class="text-xl font-semibold">${{ number_format($transport->private_price) }}
                                    </div>
                                </div>
                            @endif
                            <button onclick="addToCart('transport', {{ $transport->id }})"
                                class="w-full bg-brand-primary text-white py-3 rounded-lg hover:bg-brand-accent font-semibold">
                                Add to Cart - Book Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
