@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ content('rentals.title') }}</h1>

            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="w-full rounded-md border-gray-300">
                            <option value="">All Types</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" @selected(request('type') == $type)>{{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Location</label>
                        <input type="text" name="location" value="{{ request('location') }}"
                            class="w-full rounded-md border-gray-300" placeholder="City or area">
                    </div>
                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($rentals as $rental)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        @if ($rental->images && count($rental->images) > 0)
                            <img src="{{ Storage::url($rental->images[0]) }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center">No Image</div>
                        @endif
                        <div class="p-6">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $rental->type_badge }} capitalize">{{ $rental->type }}</span>
                            <h2 class="text-xl font-semibold mt-2">{{ $rental->display_name }}</h2>
                            <p class="text-gray-600 text-sm mb-2">{{ $rental->location }}</p>
                            <div class="flex justify-between items-center mt-4">
                                <div>
                                    <span
                                        class="text-2xl font-bold text-indigo-600">${{ number_format($rental->price_per_day) }}</span>
                                    <span class="text-gray-500 text-sm">/ day</span>
                                </div>
                                <a href="{{ route('rentals.show', $rental->id) }}"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $rentals->links() }}</div>
        </div>
    </div>
@endsection
