@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Transport: {{ $transport->name }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.transports.update', $transport) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Transport Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transport Type *</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="bus" @selected(old('type', $transport->type) == 'bus')>Bus</option>
                                <option value="train" @selected(old('type', $transport->type) == 'train')>Train</option>
                                <option value="taxi" @selected(old('type', $transport->type) == 'taxi')>Taxi</option>
                                <option value="van" @selected(old('type', $transport->type) == 'van')>Van</option>
                                <option value="minibus" @selected(old('type', $transport->type) == 'minibus')>Minibus</option>
                                <option value="coach" @selected(old('type', $transport->type) == 'coach')>Coach</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Transport Name *</label>
                            <input type="text" name="name" required value="{{ old('name', $transport->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Company Name</label>
                            <input type="text" name="company_name"
                                value="{{ old('company_name', $transport->company_name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">From Location *</label>
                                <input type="text" name="from_location" required
                                    value="{{ old('from_location', $transport->from_location) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">To Location *</label>
                                <input type="text" name="to_location" required
                                    value="{{ old('to_location', $transport->to_location) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Distance (km)</label>
                                <input type="number" name="distance_km" step="0.1"
                                    value="{{ old('distance_km', $transport->distance_km) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Duration (hours)</label>
                                <input type="number" name="duration_hours" step="0.5"
                                    value="{{ old('duration_hours', $transport->duration_hours) }}"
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
                                value="{{ old('price_per_person', $transport->price_per_person) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Private Price (USD)</label>
                            <input type="number" name="private_price" step="0.01"
                                value="{{ old('private_price', $transport->private_price) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Capacity (seats)</label>
                            <input type="number" name="capacity" value="{{ old('capacity', $transport->capacity) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Departure Times</h2>
                    <div id="departure-times-container">
                        @php $times = old('departure_times', $transport->departure_times ?? []); @endphp
                        @if (count($times) > 0)
                            @foreach ($times as $index => $time)
                                <div class="flex items-center space-x-2 mb-2">
                                    <input type="time" name="departure_times[]" value="{{ $time }}"
                                        class="rounded-md border-gray-300">
                                    <button type="button" onclick="this.parentElement.remove()"
                                        class="text-red-600">Remove</button>
                                </div>
                            @endforeach
                        @else
                            <div class="flex items-center space-x-2 mb-2">
                                <input type="time" name="departure_times[]" class="rounded-md border-gray-300">
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-red-600">Remove</button>
                            </div>
                        @endif
                    </div>
                    <button type="button" onclick="addDepartureTime()"
                        class="mt-2 text-indigo-600 hover:text-indigo-800 text-sm">+ Add Departure Time</button>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Featured Image</h2>
                    @if($transport->featured_image)
                        <img src="{{ $transport->featured_image_url }}" class="w-full h-32 object-cover rounded mb-3">
                    @endif
                    <input type="file" name="featured_image" accept="image/*" class="mt-1 block w-full text-sm">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep the current image. Recommended size: 1200x800px</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Short Description</h2>
                    <textarea name="short_description" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('short_description', $transport->short_description) }}</textarea>
                    <p class="text-xs text-gray-500 mt-1">Brief description for homepage display</p>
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
                            $selectedAmenities = old('amenities', $transport->amenities ?? []);
                        @endphp
                        @foreach ($amenityOptions as $amenity)
                            <label class="flex items-center">
                                <input type="checkbox" name="amenities[]" value="{{ $amenity }}"
                                    @checked(in_array($amenity, $selectedAmenities)) class="rounded border-gray-300">
                                <span class="ml-2 text-sm">{{ $amenity }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $transport->is_active))
                                class="rounded">
                            <span class="ml-2">Active (visible on website)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $transport->is_featured))
                                class="rounded">
                            <span class="ml-2">Featured (show on homepage)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.transports.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Transport</button>
        </div>
    </form>

    <script>
        function addDepartureTime() {
            const container = document.getElementById('departure-times-container');
            const div = document.createElement('div');
            div.className = 'flex items-center space-x-2 mb-2';
            div.innerHTML = `
        <input type="time" name="departure_times[]" class="rounded-md border-gray-300">
        <button type="button" onclick="this.parentElement.remove()" class="text-red-600">Remove</button>
    `;
            container.appendChild(div);
        }
    </script>
@endsection
