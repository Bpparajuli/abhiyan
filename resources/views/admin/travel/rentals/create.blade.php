@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Add New Rental</h1>
    </div>

    <form method="POST" action="{{ route('admin.rentals.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Rental Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rental Type *</label>
                            <select name="type" required class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">Select Type</option>
                                <option value="car">Car</option>
                                <option value="bike">Bike</option>
                                <option value="scooter">Scooter</option>
                                <option value="bicycle">Bicycle</option>
                                <option value="equipment">Equipment</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Name *</label>
                            <input type="text" name="name" required
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="e.g., Toyota Camry, Mountain Bike">
                        </div>
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Brand</label>
                                <input type="text" name="brand" class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Model</label>
                                <input type="text" name="model" class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Year</label>
                                <input type="number" name="year" class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location *</label>
                            <input type="text" name="location" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pickup Address *</label>
                            <textarea name="pickup_address" rows="2" required class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Pricing & Availability</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price per Day (USD) *</label>
                            <input type="number" name="price_per_day" step="0.01" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price per Week (USD)</label>
                            <input type="number" name="price_per_week" step="0.01"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Security Deposit (USD)</label>
                            <input type="number" name="security_deposit" step="0.01"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Quantity Available</label>
                            <input type="number" name="quantity_available" value="1"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Terms & Conditions</h2>
                    <textarea name="terms_conditions" rows="4" class="mt-1 block w-full rounded-md border-gray-300"
                        placeholder="Cancellation policy, requirements, etc."></textarea>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Images</h2>
                    @include('admin.content.partials._gallery-field', [
                        'name' => 'images',
                        'multiple' => true,
                        'hint' => 'Select multiple images from gallery or upload new files.',
                    ])
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Features</h2>
                    <div class="space-y-2">
                        @php
                            $featureOptions = [
                                'Automatic',
                                'GPS',
                                'Child Seat',
                                'Insurance Included',
                                'Unlimited Miles',
                                'Pickup Service',
                                'Dropoff Service',
                            ];
                        @endphp
                        @foreach ($featureOptions as $feature)
                            <label class="flex items-center">
                                <input type="checkbox" name="features[]" value="{{ $feature }}"
                                    class="rounded border-gray-300">
                                <span class="ml-2 text-sm">{{ $feature }}</span>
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
                    <h2 class="text-lg font-semibold mb-4">Featured Image</h2>
                    @include('admin.content.partials._gallery-field', [
                        'name' => 'featured_image',
                        'hint' => 'Recommended size: 1200x800px',
                    ])
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_available" value="1" checked class="rounded">
                            <span class="ml-2">Available for booking</span>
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
            <a href="{{ route('admin.rentals.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create
                Rental</button>
        </div>
    </form>
@endsection
