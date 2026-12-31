@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Add New Hotel</h1>
    </div>

    <form method="POST" action="{{ route('admin.hotels.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hotel Name *</label>
                            <input type="text" name="name" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">City *</label>
                                <input type="text" name="city" required
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Country *</label>
                                <input type="text" name="country" required
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Address *</label>
                            <textarea name="address" rows="2" required class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description *</label>
                            <textarea name="description" rows="6" required class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Pricing & Ratings</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Star Rating *</label>
                            <select name="star_rating" required class="mt-1 block w-full rounded-md border-gray-300">
                                @for ($i = 1; $i <= 5; $i++)
                                    <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}
                                    </option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price per Night (USD) *</label>
                            <input type="number" name="base_price_per_night" step="0.01" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Amenities</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @php
                            $amenityOptions = [
                                'WiFi',
                                'Parking',
                                'Restaurant',
                                'Pool',
                                'Spa',
                                'Gym',
                                'Room Service',
                                'Airport Shuttle',
                                'Pet Friendly',
                                'Business Center',
                            ];
                        @endphp
                        @foreach ($amenityOptions as $amenity)
                            <label class="flex items-center">
                                <input type="checkbox" name="amenities[]" value="{{ $amenity }}"
                                    class="rounded border-gray-300">
                                <span class="ml-2 text-sm">{{ $amenity }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Featured Image</h2>
                    @include('admin.content.partials._gallery-field', [
                        'name' => 'featured_image',
                        'hint' => 'Select from gallery or upload a hotel photo.',
                    ])
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded">
                            <span class="ml-2">Active (visible on website)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" class="rounded">
                            <span class="ml-2">Featured (show on homepage)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button type="submit" class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Create
                Hotel</button>
        </div>
    </form>
@endsection
