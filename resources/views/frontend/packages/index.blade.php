@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">Travel Packages</h1>

            <!-- Search Filters -->
            <div class="bg-white rounded-lg shadow p-6 mb-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Destination</label>
                        <select name="destination" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">All Destinations</option>
                            @foreach ($destinations as $dest)
                                <option value="{{ $dest }}" @selected(request('destination') == $dest)>{{ $dest }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div class="flex space-x-2">
                        <button type="submit"
                            class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Search</button>
                        <a href="{{ route('packages.index') }}"
                            class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
                    </div>
                </form>
            </div>

            <!-- Packages Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($packages as $package)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        <img src="{{ $package->featured_image_url }}" class="w-full h-48 object-cover"
                            alt="{{ $package->name }}">
                        <div class="p-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-2">{{ $package->name }}</h2>
                            <p class="text-gray-600 text-sm mb-2">{{ $package->destination }} •
                                {{ $package->duration_days }} days</p>
                            <p class="text-gray-700 text-sm mb-4">{{ Str::limit($package->short_description, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <div>
                                    @if ($package->discount_price)
                                        <span
                                            class="text-gray-400 line-through text-sm">${{ number_format($package->price) }}</span>
                                        <span
                                            class="text-2xl font-bold text-indigo-600">${{ number_format($package->discount_price) }}</span>
                                    @else
                                        <span
                                            class="text-2xl font-bold text-indigo-600">${{ number_format($package->price) }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('packages.show', $package->slug) }}"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">View</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $packages->links() }}</div>
        </div>
    </div>
@endsection
