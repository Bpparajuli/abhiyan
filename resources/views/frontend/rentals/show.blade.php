@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                @if ($rental->images && count($rental->images) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-2 p-4">
                        @foreach ($rental->images as $image)
                            <img src="{{ Storage::url($image) }}" class="w-full h-48 object-cover rounded cursor-pointer"
                                onclick="window.open(this.src)">
                        @endforeach
                    </div>
                @endif

                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $rental->type_badge }} capitalize">{{ $rental->type }}</span>
                            <h1 class="text-3xl font-bold mt-2">{{ $rental->display_name }}</h1>
                            <p class="text-gray-600 mt-1">{{ $rental->brand }} {{ $rental->model }} ({{ $rental->year }})
                            </p>
                        </div>
                        <div class="text-right">
                            <span
                                class="text-3xl font-bold text-indigo-600">${{ number_format($rental->price_per_day) }}</span>
                            <p class="text-gray-500">per day</p>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <h3 class="font-semibold mb-2">Location</h3>
                            <p class="text-gray-600">{{ $rental->location }}</p>
                            <p class="text-gray-500 text-sm mt-1">{{ $rental->pickup_address }}</p>
                        </div>
                        <div>
                            <h3 class="font-semibold mb-2">Features</h3>
                            <div class="flex flex-wrap gap-2">
                                @if ($rental->features)
                                    @foreach ($rental->features as $feature)
                                        <span class="px-2 py-1 bg-gray-100 rounded-full text-sm">✓
                                            {{ $feature }}</span>
                                    @endforeach
                                @else
                                    <span class="text-gray-500">No features listed</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if ($rental->price_per_week)
                        <div class="mt-4 bg-gray-50 p-3 rounded-lg">
                            <span class="text-gray-600">Weekly rate:</span>
                            <span class="font-semibold">${{ number_format($rental->price_per_week) }}</span>
                            <span class="text-gray-500 text-sm"> (save
                                ${{ number_format($rental->price_per_day * 7 - $rental->price_per_week) }})</span>
                        </div>
                    @endif

                    @if ($rental->security_deposit)
                        <div class="mt-2 text-sm text-gray-500">
                            💰 Security deposit: ${{ number_format($rental->security_deposit) }}
                        </div>
                    @endif

                    @if ($rental->terms_conditions)
                        <div class="mt-6 border-t pt-6">
                            <h3 class="font-semibold mb-2">Terms & Conditions</h3>
                            <p class="text-gray-600 text-sm">{{ $rental->terms_conditions }}</p>
                        </div>
                    @endif

                    <div class="mt-6 border-t pt-6">
                        <button onclick="addToCart('rental', {{ $rental->id }})"
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">
                            Add to Cart - Book Now
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
