@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ content('guides.title') }}</h1>

            <!-- Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Language</label>
                        <select name="language" class="w-full rounded-md border-gray-300">
                            <option value="">All Languages</option>
                            @foreach ($languages as $lang)
                                <option value="{{ $lang }}" @selected(request('language') == $lang)>{{ $lang }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Specialization</label>
                        <select name="specialization" class="w-full rounded-md border-gray-300">
                            <option value="">All Specializations</option>
                            @foreach ($specializations as $spec)
                                <option value="{{ $spec }}" @selected(request('specialization') == $spec)>{{ $spec }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                    </div>
                </form>
            </div>

            <!-- Guides Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($guides as $guide)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        <div class="relative">
                            <img src="{{ $guide->profile_image_url }}" class="w-full h-64 object-cover"
                                alt="{{ $guide->name }}">
                            @if ($guide->is_featured)
                                <span
                                    class="absolute top-2 right-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded">Featured</span>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-2">
                                <h2 class="text-xl font-semibold text-gray-900">{{ $guide->name }}</h2>
                                <div class="text-right">
                                    <span
                                        class="text-2xl font-bold text-indigo-600">${{ number_format($guide->daily_rate) }}</span>
                                    <span class="text-gray-500 text-sm">/ day</span>
                                </div>
                            </div>

                            <div class="mb-2">
                                @if ($guide->average_rating > 0)
                                    <div class="flex items-center">
                                        <div class="flex text-yellow-400">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $guide->average_rating)
                                                    ★
                                                @else
                                                    ☆
                                                @endif
                                            @endfor
                                        </div>
                                        <span class="text-sm text-gray-500 ml-2">({{ $guide->total_reviews }}
                                            reviews)</span>
                                    </div>
                                @endif
                            </div>

                            <p class="text-gray-600 text-sm mb-2">
                                <strong>Languages:</strong> {{ $guide->languages_list }}
                            </p>
                            <p class="text-gray-600 text-sm mb-3">
                                <strong>Specializes in:</strong> {{ $guide->specializations_list }}
                            </p>
                            <p class="text-gray-700 text-sm mb-4 line-clamp-2">{{ Str::limit($guide->bio, 100) }}</p>

                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-500">{{ $guide->years_experience }} years exp.</span>
                                <button onclick="addToCart('guide', {{ $guide->id }})"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">
                                    Hire Guide
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $guides->links() }}</div>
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
