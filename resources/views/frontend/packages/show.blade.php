@extends('layouts.app')

@section('title', $package->seo_title ?: $package->name)
@section('meta_description', $package->meta_description ?: \Illuminate\Support\Str::limit($package->short_description, 155))

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('packages.index') }}" class="hover:text-indigo-600">Packages</a>
                <span class="mx-2">/</span>
                <span class="text-gray-700">{{ $package->name }}</span>
            </nav>

            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $package->featured_image_url }}" class="w-full h-96 object-cover"
                    alt="{{ $package->name }}">

                @if (count($package->gallery_image_urls))
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-2 p-3 bg-gray-50">
                        @foreach ($package->gallery_with_meta as $image)
                            <figure>
                                <img src="{{ $image['url'] }}" alt="{{ $image['caption'] ?: $package->name }}"
                                    class="w-full h-24 object-cover rounded" loading="lazy">
                                @if ($image['caption'])
                                    <figcaption class="text-xs text-gray-500 mt-1">{{ $image['caption'] }}</figcaption>
                                @endif
                            </figure>
                        @endforeach
                    </div>
                @endif

                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-4">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $package->name }}</h1>
                            <p class="text-gray-600">{{ $package->duration_days }} days /
                                {{ $package->duration_nights }} nights</p>

                            @if ($package->destinations->isNotEmpty())
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @foreach ($package->destinations as $destination)
                                        <a href="{{ route('destinations.show', $destination->slug) }}"
                                            class="text-xs px-3 py-1 rounded-full {{ $destination->pivot->is_primary ? 'bg-indigo-600 text-white' : 'bg-indigo-50 text-indigo-700' }}">
                                            {{ $destination->name }}
                                            @if ($destination->pivot->is_primary)
                                                <span class="ml-1">★</span>
                                            @endif
                                        </a>
                                    @endforeach
                                </div>
                            @elseif ($package->destination)
                                <p class="text-sm text-gray-500 mt-2">{{ $package->destination }}</p>
                            @endif
                        </div>
                        <div class="text-left md:text-right">
                            @if ($package->is_price_on_request)
                                <span class="text-2xl font-bold text-indigo-600">Price on request</span>
                            @elseif ($package->discount_price)
                                <span class="text-gray-400 line-through text-lg">{{ $package->currency }}
                                    {{ number_format($package->price) }}</span>
                                <span class="text-3xl font-bold text-indigo-600">{{ $package->currency }}
                                    {{ number_format($package->discount_price) }}</span>
                            @else
                                <span class="text-3xl font-bold text-indigo-600">{{ $package->currency }}
                                    {{ number_format($package->price) }}</span>
                            @endif
                            <p class="text-gray-500 text-sm">per person</p>
                        </div>
                    </div>

                    @if ($package->category || $package->tour_type || $package->difficulty_level)
                        <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-600">
                            @if ($package->category)
                                <span><strong>Category:</strong> {{ $package->category }}</span>
                            @endif
                            @if ($package->tour_type)
                                <span class="capitalize"><strong>Tour:</strong> {{ $package->tour_type }}</span>
                            @endif
                            @if ($package->difficulty_level)
                                <span class="capitalize"><strong>Difficulty:</strong> {{ $package->difficulty_level }}</span>
                            @endif
                            @if ($package->max_group_size)
                                <span><strong>Max group:</strong> {{ $package->max_group_size }}</span>
                            @endif
                        </div>
                    @endif

                    <div class="mt-6">
                        <h2 class="text-xl font-semibold mb-4">Description</h2>
                        <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $package->full_description }}</p>
                    </div>

                    @if (is_array($package->activities) && count($package->activities))
                        <div class="mt-6">
                            <h2 class="text-xl font-semibold mb-3">Activities</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($package->activities as $activity)
                                    <span class="text-sm bg-gray-100 text-gray-700 px-3 py-1 rounded-full">{{ $activity }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if (is_array($package->itinerary) && count($package->itinerary))
                        <div class="mt-6">
                            <h2 class="text-xl font-semibold mb-4">Itinerary</h2>
                            <div class="space-y-4">
                                @foreach ($package->itinerary as $day)
                                    <div class="border-l-4 border-indigo-500 pl-4">
                                        <h3 class="font-semibold">Day {{ $day['day'] ?? $loop->iteration }}:
                                            {{ $day['title'] ?? '' }}</h3>
                                        @if (!empty($day['location']))
                                            <p class="text-sm text-indigo-600">{{ $day['location'] }}</p>
                                        @endif
                                        @if (!empty($day['description']))
                                            <p class="text-gray-600 whitespace-pre-line">{{ $day['description'] }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-4 mt-1 text-xs text-gray-500">
                                            @if (!empty($day['activities']))
                                                <span>🏃 {{ $day['activities'] }}</span>
                                            @endif
                                            @if (!empty($day['accommodation']))
                                                <span>🏨 {{ $day['accommodation'] }}</span>
                                            @endif
                                            @if (!empty($day['meals']))
                                                <span>🍽️ {{ $day['meals'] }}</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        @if (is_array($package->inclusions) && count($package->inclusions))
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

                        @if (is_array($package->exclusions) && count($package->exclusions))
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

                    @php
                        $infos = [
                            'Important Notes' => $package->important_notes,
                            'Travel Requirements' => $package->travel_requirements,
                            'Cancellation Policy' => $package->cancellation_policy,
                            'Booking Conditions' => $package->booking_conditions,
                        ];
                    @endphp
                    @if (collect($infos)->filter()->count())
                        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($infos as $label => $value)
                                @if ($value)
                                    <div>
                                        <h3 class="font-semibold text-gray-900 mb-2">{{ $label }}</h3>
                                        <p class="text-gray-600 text-sm whitespace-pre-line">{{ $value }}</p>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    @endif

                    @if (is_array($package->faqs) && count($package->faqs))
                        <div class="mt-8">
                            <h2 class="text-xl font-semibold mb-4">Frequently Asked Questions</h2>
                            <div class="space-y-3">
                                @foreach ($package->faqs as $faq)
                                    <details class="bg-gray-50 rounded-lg p-4">
                                        <summary class="font-medium cursor-pointer">{{ $faq['question'] ?? '' }}</summary>
                                        <p class="text-gray-600 mt-2 text-sm">{{ $faq['answer'] ?? '' }}</p>
                                    </details>
                                @endforeach
                            </div>
                        </div>
                    @endif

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
                                <img src="{{ $related->featured_image_url }}" class="w-full h-40 object-cover"
                                    alt="{{ $related->name }}" loading="lazy">
                                <div class="p-4">
                                    <h3 class="font-semibold">{{ $related->name }}</h3>
                                    <p class="text-sm text-gray-500">{{ $related->duration_days }} days</p>
                                    <p class="text-indigo-600 font-bold mt-2">
                                        @if ($related->is_price_on_request)
                                            Price on request
                                        @else
                                            {{ $related->currency }} {{ number_format($related->final_price) }}
                                        @endif
                                    </p>
                                    <a href="{{ route('packages.show', $related->slug) }}"
                                        class="text-indigo-600 text-sm hover:text-indigo-800 mt-2 inline-block">View
                                        Details →</a>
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
