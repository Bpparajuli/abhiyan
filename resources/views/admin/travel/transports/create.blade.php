@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Add New Transport</h1>
    </div>

    <form method="POST" action="{{ route('admin.transports.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Transport Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transport Type *</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">Select Type</option>
                                <option value="bus">Bus</option>
                                <option value="train">Train</option>
                                <option value="taxi">Taxi</option>
                                <option value="van">Van</option>
                                <option value="minibus">Minibus</option>
                                <option value="coach">Coach</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transport Name *</label>
                            <input type="text" name="name" required
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="e.g., Luxury Bus, Express Train">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Company Name</label>
                            <input type="text" name="company_name" class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">From Location *</label>
                                <input type="text" name="from_location" required
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">To Location *</label>
                                <input type="text" name="to_location" required
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Distance (km)</label>
                                <input type="number" name="distance_km" step="0.1"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Duration (hours)</label>
                                <input type="number" name="duration_hours" step="0.5"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Pricing & Capacity</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price per Person (USD) *</label>
                            <input type="number" name="price_per_person" step="0.01" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Private Price (USD)</label>
                            <input type="number" name="private_price" step="0.01"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacity (seats)</label>
                            <input type="number" name="capacity" class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Departure Times</h2>
                    <div id="departure-times-container">
                        <div class="flex items-center space-x-2 mb-2" id="departure-time-0">
                            <input type="time" name="departure_times[]" class="rounded-md border-gray-300">
                            <button type="button" onclick="this.parentElement.remove()"
                                class="text-red-600">Remove</button>
                        </div>
                    </div>
                    <button type="button" onclick="addDepartureTime()"
                        class="mt-2 text-indigo-600 hover:text-indigo-800 text-sm">+ Add Departure Time</button>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Featured Image</h2>
                    @include('admin.content.partials._gallery-field', [
                        'name' => 'featured_image',
                        'hint' => 'Recommended size: 1200x800px',
                    ])
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Amenities</h2>
                    <div class="space-y-2">
                        @php
                            $amenityOptions = [
                                'AC',
                                'WiFi',
                                'TV',
                                'Refreshments',
                                'Restroom',
                                'Charger',
                                'Luggage Space',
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

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Short Description</h2>
                    <textarea name="short_description" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('short_description') }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Brief description for homepage display</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-3">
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

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.transports.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create
                Transport</button>
        </div>
    </form>

    <script>
        function addDepartureTime() {
            const container = document.getElementById('departure-times-container');
            const index = container.children.length;
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.id = `departure-time-${index}`;
            div.innerHTML = `
        <input type="time" name="departure_times[]" class="rounded-md border-gray-300">
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600">Remove</button>
    `;
            container.appendChild(div);
        }
    </script>
@endsection
