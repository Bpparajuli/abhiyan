@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $package->featured_image_url }}" class="w-full h-96 object-cover" alt="{{ $package->name }}">

                <div class="p-6">
                    <div class="flex justify-between items-start">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $package->name }}</h1>
                            <p class="text-gray-600">{{ $package->destination }} • {{ $package->duration_days }} days /
                                {{ $package->duration_nights }} nights</p>
                        </div>
                        <div class="text-right">
                            @if ($package->discount_price)
                                <span
                                    class="text-gray-400 line-through text-lg">${{ number_format($package->price) }}</span>
                                <span
                                    class="text-3xl font-bold text-indigo-600">${{ number_format($package->discount_price) }}</span>
                            @else
                                <span
                                    class="text-3xl font-bold text-indigo-600">${{ number_format($package->price) }}</span>
                            @endif
                            <p class="text-gray-500 text-sm">per person</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <h2 class="text-xl font-semibold mb-4">Description</h2>
                        <p class="text-gray-700 leading-relaxed">{{ $package->full_description }}</p>
                    </div>

                    @if ($package->itinerary)
                        <div class="mt-6">
                            <h2 class="text-xl font-semibold mb-4">Itinerary</h2>
                            <div class="space-y-4">
                                @foreach ($package->itinerary as $day)
                                    <div class="border-l-4 border-indigo-500 pl-4">
                                        <h3 class="font-semibold">Day {{ $day['day'] }}: {{ $day['title'] }}</h3>
                                        <p class="text-gray-600">{{ $day['description'] }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-6 mt-6">
                        @if ($package->inclusions)
                            <div>
                                <h2 class="text-xl font-semibold mb-4 text-green-600">✓ Inclusions</h2>
                                <ul class="space-y-2">
                                    @foreach ($package->inclusions as $item)
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-green-500 mr-2 mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M5 13l4 4L19 7"></path>
                                            </svg>
                                            {{ $item }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($package->exclusions)
                            <div>
                                <h2 class="text-xl font-semibold mb-4 text-red-600">✗ Exclusions</h2>
                                <ul class="space-y-2">
                                    @foreach ($package->exclusions as $item)
                                        <li class="flex items-start">
                                            <svg class="w-5 h-5 text-red-500 mr-2 mt-0.5" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                            {{ $item }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 pt-6 border-t">
                        <button onclick="addToCart('package', {{ $package->id }})"
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">
                            Book This Package
                        </button>
                    </div>
                </div>
            </div>

            @if ($relatedPackages->count())
                <div class="mt-8">
                    <h2 class="text-2xl font-bold mb-4">Related Packages</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($relatedPackages as $related)
                            <div class="bg-white rounded-lg shadow overflow-hidden">
                                <img src="{{ $related->featured_image_url }}" class="w-full h-40 object-cover">
                                <div class="p-4">
                                    <h3 class="font-semibold">{{ $related->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $related->duration_days }} days</p>
                                    <p class="text-indigo-600 font-bold mt-2">${{ number_format($related->final_price) }}
                                    </p>
                                    <a href="{{ route('packages.show', $related->slug) }}"
                                        class="text-indigo-600 text-sm hover:text-indigo-800 mt-2 inline-block">View Details
                                        →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        function addToCart(type, id) {
            fetch('{{ route('booking.add-to-cart') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        type: type,
                        id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Package added to cart!');
                        window.location.href = '{{ route('booking.checkout') }}';
                    } else {
                        alert(data.message);
                    }
                });
        }
    </script>
@endsection
