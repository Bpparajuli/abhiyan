@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="{{ $guide->profile_image_url }}" class="w-full h-96 object-cover" alt="{{ $guide->name }}">
                        <div class="p-6">
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $guide->name }}</h1>

                            @if ($guide->average_rating > 0)
                                <div class="flex items-center mb-4">
                                    <div class="flex text-yellow-400 text-lg">
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $guide->average_rating)
                                                ★
                                            @else
                                                ☆
                                            @endif
                                        @endfor
                                    </div>
                                    <span class="text-gray-600 ml-2">{{ $guide->average_rating }} out of 5
                                        ({{ $guide->total_reviews }} reviews)</span>
                                </div>
                            @endif

                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-gray-50 p-3 rounded">
                                    <p class="text-sm text-gray-500">Languages</p>
                                    <p class="font-medium">{{ $guide->languages_list }}</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded">
                                    <p class="text-sm text-gray-500">Specializations</p>
                                    <p class="font-medium">{{ $guide->specializations_list }}</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded">
                                    <p class="text-sm text-gray-500">Experience</p>
                                    <p class="font-medium">{{ $guide->years_experience }} years</p>
                                </div>
                                <div class="bg-gray-50 p-3 rounded">
                                    <p class="text-sm text-gray-500">Contact</p>
                                    <p class="font-medium">{{ $guide->email ?? 'N/A' }}<br>{{ $guide->phone ?? 'N/A' }}</p>
                                </div>
                            </div>

                            <div class="mb-6">
                                <h2 class="text-xl font-semibold mb-3">About {{ $guide->name }}</h2>
                                <p class="text-gray-700 leading-relaxed">{{ $guide->bio }}</p>
                            </div>

                            @if ($guide->certifications)
                                <div class="mb-6">
                                    <h2 class="text-xl font-semibold mb-3">Certifications</h2>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($guide->certifications as $cert)
                                            <span
                                                class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm">{{ $cert }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if ($guide->portfolio_images)
                                <div>
                                    <h2 class="text-xl font-semibold mb-3">Portfolio</h2>
                                    <div class="grid grid-cols-3 gap-2">
                                        @foreach ($guide->portfolio_images as $image)
                                            <img src="{{ Storage::url($image) }}"
                                                class="w-full h-32 object-cover rounded cursor-pointer"
                                                onclick="window.open(this.src)">
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6 sticky top-6">
                        <h2 class="text-xl font-semibold mb-4">Hire This Guide</h2>

                        <div class="mb-4">
                            <div class="flex justify-between items-center border-b pb-2">
                                <span class="text-gray-600">Daily Rate</span>
                                <span
                                    class="text-2xl font-bold text-indigo-600">${{ number_format($guide->daily_rate) }}</span>
                            </div>
                            @if ($guide->hourly_rate)
                                <div class="flex justify-between items-center pt-2">
                                    <span class="text-gray-600">Hourly Rate</span>
                                    <span class="font-semibold">${{ number_format($guide->hourly_rate) }}/hour</span>
                                </div>
                            @endif
                        </div>

                        <button onclick="addToCart('guide', {{ $guide->id }})"
                            class="w-full bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 font-semibold">
                            Add to Cart - Hire Now
                        </button>

                        <div class="mt-4 text-center text-sm text-gray-500">
                            <p>✓ Licensed professional guide</p>
                            <p>✓ Flexible booking options</p>
                            <p>✓ Free cancellation up to 7 days</p>
                        </div>
                    </div>

                    @if ($relatedGuides->count())
                        <div class="bg-white rounded-lg shadow p-6 mt-6">
                            <h2 class="text-lg font-semibold mb-4">Similar Guides</h2>
                            <div class="space-y-3">
                                @foreach ($relatedGuides as $related)
                                    <a href="{{ route('guides.show', $related->slug) }}"
                                        class="flex items-center space-x-3 hover:bg-gray-50 p-2 rounded">
                                        <img src="{{ $related->profile_image_url }}"
                                            class="w-12 h-12 rounded-full object-cover">
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $related->name }}</p>
                                            <p class="text-sm text-gray-500">${{ number_format($related->daily_rate) }}/day
                                            </p>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>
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
                        alert('Guide added to cart! Proceed to checkout.');
                        window.location.href = '{{ route('booking.checkout') }}';
                    } else {
                        alert(data.message);
                    }
                });
        }
    </script>
@endsection
