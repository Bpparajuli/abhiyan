@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Create New Package</h1>
    </div>

    <form method="POST" action="{{ route('admin.packages.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Form - 2 columns -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Package Name *</label>
                            <input type="text" name="name" required value="{{ old('name') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Destination *</label>
                            <input type="text" name="destination" required value="{{ old('destination') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Short Description *</label>
                            <textarea name="short_description" rows="3" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('short_description') }}</textarea>
                            <p class="text-xs text-gray-500 mt-1">Brief description shown in package listings (max 500
                                chars)</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Description *</label>
                            <textarea name="full_description" rows="10" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('full_description') }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Duration -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Pricing & Duration</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Duration (Days) *</label>
                            <input type="number" name="duration_days" required value="{{ old('duration_days', 5) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Regular Price (USD) *</label>
                            <input type="number" name="price" step="0.01" required value="{{ old('price') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Discount Price (USD)</label>
                            <input type="number" name="discount_price" step="0.01" value="{{ old('discount_price') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Max Group Size</label>
                            <input type="number" name="max_group_size" value="{{ old('max_group_size') }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Min Group Size</label>
                            <input type="number" name="min_group_size" value="{{ old('min_group_size', 1) }}"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Difficulty Level</label>
                            <select name="difficulty_level"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select</option>
                                <option value="easy">Easy</option>
                                <option value="moderate">Moderate</option>
                                <option value="difficult">Difficult</option>
                                <option value="expert">Expert</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Itinerary -->
                <div class="bg-white rounded-lg shadow p-6" x-data="{ days: [] }">
                    <h2 class="text-lg font-semibold mb-4">Itinerary</h2>
                    <div id="itinerary-container">
                        <div class="space-y-3" id="itinerary-list">
                            <!-- Dynamic itinerary items will be added here -->
                        </div>
                        <button type="button" onclick="addItineraryDay()"
                            class="mt-3 text-indigo-600 hover:text-indigo-800">
                            + Add Day
                        </button>
                    </div>
                    <input type="hidden" name="itinerary" id="itinerary-json">
                </div>

                <!-- Inclusions & Exclusions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Inclusions & Exclusions</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Inclusions (one per line)</label>
                            <textarea name="inclusions" rows="5" placeholder="Airport transfers&#10;Accommodation&#10;Daily breakfast&#10;..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('inclusions') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Exclusions (one per line)</label>
                            <textarea name="exclusions" rows="5"
                                placeholder="International flights&#10;Travel insurance&#10;Visa fees&#10;..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('exclusions') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar - 1 column -->
            <div class="space-y-6">
                <!-- Images -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Images</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Featured Image *</label>
                            <input type="file" name="featured_image" accept="image/*" required
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">Recommended: 1200x800px, JPG/PNG/WebP</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Gallery Images</label>
                            <input type="file" name="gallery_images[]" multiple accept="image/*"
                                class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                            <p class="text-xs text-gray-500 mt-1">Select multiple images. Recommended: 800x600px</p>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Active (visible on website)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1"
                                class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                            <span class="ml-2 text-sm text-gray-700">Featured (show on homepage)</span>
                        </label>
                    </div>
                </div>

                <!-- Best Season -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Best Season</h2>
                    <div class="grid grid-cols-2 gap-2">
                        @php
                            $months = [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec',
                            ];
                        @endphp
                        @foreach ($months as $month)
                            <label class="flex items-center">
                                <input type="checkbox" name="best_season[]" value="{{ $month }}"
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-700">{{ $month }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.packages.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Create
                Package</button>
        </div>
    </form>

    <script>
        const existingItinerary = @json($package->itinerary);
        if (existingItinerary && existingItinerary.length) {
            existingItinerary.forEach((day, index) => {
                addItineraryDayWithData(day.day, day.title, day.description);
            });
        }

        function addItineraryDay() {
            const container = document.getElementById('itinerary-list');
            const dayNum = container.children.length + 1;
            const div = document.createElement('div');
            div.className = 'border rounded-lg p-4 bg-gray-50';
            div.innerHTML = `
        <div class="flex justify-between items-center mb-2">
            <h4 class="font-medium">Day ${dayNum}</h4>
            <button type="button" onclick="this.closest('.border').remove()" class="text-red-600 text-sm">Remove</button>
        </div>
        <input type="text" name="day_title_${dayNum}" placeholder="Title (e.g., Arrival in Kathmandu)" class="w-full rounded-md border-gray-300 mb-2">
        <textarea name="day_desc_${dayNum}" rows="3" placeholder="Description of activities..." class="w-full rounded-md border-gray-300"></textarea>
    `;
            container.appendChild(div);
        }

        document.querySelector('form').addEventListener('submit', function() {
            const days = [];
            const container = document.getElementById('itinerary-list');
            for (let i = 0; i < container.children.length; i++) {
                const day = container.children[i];
                const title = day.querySelector('input[name^="day_title_"]').value;
                const description = day.querySelector('textarea[name^="day_desc_"]').value;
                if (title || description) {
                    days.push({
                        day: i + 1,
                        title: title,
                        description: description
                    });
                }
            }
            document.getElementById('itinerary-json').value = JSON.stringify(days);
        });
    </script>
@endsection
