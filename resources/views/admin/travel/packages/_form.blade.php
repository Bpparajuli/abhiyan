@php
    $pkg = $package ?? null;

    $itineraryRows = old('itinerary');
    if (!is_array($itineraryRows)) {
        $itineraryRows = $pkg && is_array($pkg->itinerary) ? $pkg->itinerary : [];
    }

    $faqRows = old('faqs');
    if (!is_array($faqRows)) {
        $faqRows = $pkg && is_array($pkg->faqs) ? $pkg->faqs : [];
    }

    $selectedDests = old('destinations', $selectedDestinations ?? []);
    if (!is_array($selectedDests)) {
        $selectedDests = [];
    }
    $selectedDests = array_map('intval', $selectedDests);

    $primaryDest = old('primary_destination', $primaryDestination ?? null);
    $selectedSeasons = old('best_season', $pkg->best_season ?? []);
    $selectedSeasons = is_array($selectedSeasons) ? $selectedSeasons : [];
    $selectedTravelers = old('traveler_types', $pkg->traveler_types ?? []);
    $selectedTravelers = is_array($selectedTravelers) ? $selectedTravelers : [];
    $selectedActivities = old('activities', $pkg->activities ?? []);
    $selectedActivities = is_array($selectedActivities) ? $selectedActivities : [];

    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $travelerTypes = ['Families', 'Couples', 'Solo Travelers', 'Groups', 'Adventure Seekers', 'Seniors', 'Students'];
    $activityTypes = ['Trekking', 'Hiking', 'Sightseeing', 'Rafting', 'Safari', 'Cultural Tours', 'Photography', 'Paragliding', 'Mountain Climbing', 'Boating', 'Camping', 'Yoga & Wellness'];

    $statusValue = old('status', $pkg->status ?? ($pkg && !$pkg->is_active ? 'inactive' : 'published'));
@endphp

<form method="POST" action="{{ $pkg ? route('admin.packages.update', $pkg) : route('admin.packages.store') }}"
    enctype="multipart/form-data" x-data="{ tab: 'basic' }">
    @csrf
    @if ($pkg)
        @method('PUT')
    @endif

    <div class="border-b border-gray-200 mb-6">
        <nav class="flex flex-wrap gap-1 -mb-px">
            @foreach (['basic' => 'Basic Info', 'details' => 'Package Details', 'itinerary' => 'Itinerary', 'media' => 'Images & Media', 'seo' => 'SEO', 'more' => 'Additional Info'] as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'"
                    :class="tab === '{{ $key }}' ? 'border-indigo-600 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700'"
                    class="px-4 py-2 border-b-2 font-medium text-sm">{{ $label }}</button>
            @endforeach
        </nav>
    </div>

    {{-- BASIC --}}
    <div x-show="tab === 'basic'" class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <h2 class="text-lg font-semibold">Basic Information</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Package Title *</label>
                    <input type="text" name="name" required value="{{ old('name', $pkg->name ?? '') }}"
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">URL Slug</label>
                    <input type="text" name="slug" value="{{ old('slug', $pkg->slug ?? '') }}"
                        placeholder="Auto-generated from title if left empty"
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Package Category / Type</label>
                    <input type="text" name="category" value="{{ old('category', $pkg->category ?? '') }}"
                        placeholder="e.g. Trekking, Luxury, Honeymoon"
                        class="mt-1 block w-full rounded-md border-gray-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Short Description *</label>
                    <textarea name="short_description" rows="3" required maxlength="500"
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('short_description', $pkg->short_description ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Full Description *</label>
                    <textarea name="full_description" rows="8" required
                        class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('full_description', $pkg->full_description ?? '') }}</textarea>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <h2 class="text-lg font-semibold">Destinations</h2>
                <p class="text-xs text-gray-500">Select all destinations this package covers. Choose the primary one below.
                </p>
                <div>
                    <input type="text" id="destSearch" placeholder="Search destinations..."
                        onkeyup="filterDestinations(this.value)"
                        class="w-full rounded-md border-gray-300 mb-2">
                    <div class="border rounded-md p-3 max-h-64 overflow-y-auto" id="destList">
                        @forelse ($destinationOptions as $option)
                            <label class="dest-option flex items-center py-1 cursor-pointer"
                                data-name="{{ strtolower($option['full_path']) }}">
                                <input type="checkbox" name="destinations[]" value="{{ $option['id'] }}"
                                    @checked(in_array((int) $option['id'], $selectedDests, true))
                                    class="rounded border-gray-300 text-indigo-600">
                                <span class="ml-2 text-sm text-gray-700"
                                    style="padding-left: {{ $option['depth'] * 16 }}px">
                                    {{ $option['name'] }}
                                </span>
                            </label>
                        @empty
                            <p class="text-sm text-gray-500">No destinations yet. Create destinations in the admin panel
                                first.</p>
                        @endforelse
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Primary Destination</label>
                        <select name="primary_destination" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">— None —</option>
                            @foreach ($destinationOptions as $option)
                                <option value="{{ $option['id'] }}" @selected((string) $primaryDest === (string) $option['id'])>
                                    {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Destination Label (optional)</label>
                        <input type="text" name="destination" value="{{ old('destination', $pkg->destination ?? '') }}"
                            placeholder="Auto from primary destination"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6 space-y-3">
                <h2 class="text-lg font-semibold">Publication</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" class="mt-1 block w-full rounded-md border-gray-300">
                        <option value="published" @selected($statusValue === 'published')>Published</option>
                        <option value="draft" @selected($statusValue === 'draft')>Draft</option>
                        <option value="inactive" @selected($statusValue === 'inactive')>Inactive</option>
                    </select>
                </div>
                <label class="flex items-center">
                    <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $pkg->is_featured ?? false))
                        class="rounded border-gray-300 text-indigo-600">
                    <span class="ml-2 text-sm text-gray-700">Featured package</span>
                </label>
            </div>
        </div>
    </div>

    {{-- DETAILS --}}
    <div x-show="tab === 'details'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Pricing &amp; Duration</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Duration (Days) *</label>
                        <input type="number" name="duration_days" required
                            value="{{ old('duration_days', $pkg->duration_days ?? 5) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Currency</label>
                        <input type="text" name="currency" value="{{ old('currency', $pkg->currency ?? 'USD') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $pkg->price ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Discount Price</label>
                        <input type="number" step="0.01" name="discount_price"
                            value="{{ old('discount_price', $pkg->discount_price ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Min Group Size</label>
                        <input type="number" name="min_group_size" value="{{ old('min_group_size', $pkg->min_group_size ?? 1) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Max Group Size</label>
                        <input type="number" name="max_group_size" value="{{ old('max_group_size', $pkg->max_group_size ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tour Type</label>
                        <select name="tour_type" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">Select</option>
                            <option value="group" @selected(old('tour_type', $pkg->tour_type ?? '') === 'group')>Group Tour</option>
                            <option value="private" @selected(old('tour_type', $pkg->tour_type ?? '') === 'private')>Private Tour</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Difficulty Level</label>
                        <select name="difficulty_level" class="mt-1 block w-full rounded-md border-gray-300">
                            <option value="">Select</option>
                            @foreach (['easy' => 'Easy', 'moderate' => 'Moderate', 'difficult' => 'Difficult', 'expert' => 'Expert'] as $val => $label)
                                <option value="{{ $val }}" @selected(old('difficulty_level', $pkg->difficulty_level ?? '') === $val)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <label class="flex items-center mt-4">
                    <input type="checkbox" name="is_price_on_request" value="1" @checked(old('is_price_on_request', $pkg->is_price_on_request ?? false))
                        class="rounded border-gray-300 text-indigo-600">
                    <span class="ml-2 text-sm text-gray-700">Price on request</span>
                </label>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Best Travel Season</h2>
                <div class="grid grid-cols-3 md:grid-cols-6 gap-2">
                    @foreach ($months as $month)
                        <label class="flex items-center">
                            <input type="checkbox" name="best_season[]" value="{{ $month }}"
                                @checked(in_array($month, $selectedSeasons, true)) class="rounded border-gray-300 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">{{ $month }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Inclusions &amp; Exclusions</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Inclusions (one per line)</label>
                        <textarea name="inclusions" rows="6" class="mt-1 block w-full rounded-md border-gray-300">{{ old('inclusions', is_array($pkg->inclusions ?? null) ? implode("\n", $pkg->inclusions) : ($pkg->inclusions ?? '')) }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Exclusions (one per line)</label>
                        <textarea name="exclusions" rows="6" class="mt-1 block w-full rounded-md border-gray-300">{{ old('exclusions', is_array($pkg->exclusions ?? null) ? implode("\n", $pkg->exclusions) : ($pkg->exclusions ?? '')) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Suitable Traveler Types</h2>
                <div class="space-y-2">
                    @foreach ($travelerTypes as $type)
                        <label class="flex items-center">
                            <input type="checkbox" name="traveler_types[]" value="{{ $type }}"
                                @checked(in_array($type, $selectedTravelers, true)) class="rounded border-gray-300 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">{{ $type }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Available Activities</h2>
                <div class="space-y-2">
                    @foreach ($activityTypes as $activity)
                        <label class="flex items-center">
                            <input type="checkbox" name="activities[]" value="{{ $activity }}"
                                @checked(in_array($activity, $selectedActivities, true)) class="rounded border-gray-300 text-indigo-600">
                            <span class="ml-2 text-sm text-gray-700">{{ $activity }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ITINERARY --}}
    <div x-show="tab === 'itinerary'" x-cloak>
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Day-by-Day Itinerary</h2>
                <button type="button" onclick="addItineraryRow()"
                    class="text-indigo-600 hover:text-indigo-800 font-medium">+ Add Day</button>
            </div>
            <div id="itinerary-list" class="space-y-3">
                @foreach ($itineraryRows as $i => $day)
                    <div class="itinerary-row border rounded-lg p-4 bg-gray-50" data-row>
                        <div class="flex justify-between items-center mb-3">
                            <h4 class="font-medium">Day <span class="day-num">{{ $loop->iteration }}</span></h4>
                            <div class="flex gap-3 text-sm">
                                <button type="button" onclick="moveItinerary(this,-1)"
                                    class="text-gray-600 hover:text-gray-900" title="Move up">↑</button>
                                <button type="button" onclick="moveItinerary(this,1)"
                                    class="text-gray-600 hover:text-gray-900" title="Move down">↓</button>
                                <button type="button" onclick="removeItinerary(this)"
                                    class="text-red-600 hover:text-red-800">Remove</button>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <input type="text" name="itinerary[{{ $i }}][title]"
                                value="{{ $day['title'] ?? '' }}" placeholder="Day title"
                                class="md:col-span-2 rounded-md border-gray-300">
                            <input type="text" name="itinerary[{{ $i }}][location]"
                                value="{{ $day['location'] ?? '' }}" placeholder="Location / destination"
                                class="rounded-md border-gray-300">
                            <input type="text" name="itinerary[{{ $i }}][accommodation]"
                                value="{{ $day['accommodation'] ?? '' }}" placeholder="Accommodation"
                                class="rounded-md border-gray-300">
                            <textarea name="itinerary[{{ $i }}][description]" rows="2" placeholder="Description"
                                class="md:col-span-2 rounded-md border-gray-300">{{ $day['description'] ?? '' }}</textarea>
                            <input type="text" name="itinerary[{{ $i }}][activities]"
                                value="{{ $day['activities'] ?? '' }}" placeholder="Optional activities"
                                class="rounded-md border-gray-300">
                            <input type="text" name="itinerary[{{ $i }}][meals]"
                                value="{{ $day['meals'] ?? '' }}" placeholder="Optional meals"
                                class="rounded-md border-gray-300">
                        </div>
                    </div>
                @endforeach
            </div>
            <p class="text-xs text-gray-500 mt-3">Tip: use ↑ / ↓ to reorder days. Day numbers are saved in order.</p>
        </div>
    </div>

    {{-- MEDIA --}}
    <div x-show="tab === 'media'" x-cloak class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <h2 class="text-lg font-semibold">Images</h2>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Featured Image</label>
                    @if ($pkg && $pkg->featured_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($pkg->featured_image))
                        <img src="{{ $pkg->featured_image_url }}" alt="{{ $pkg->name }}"
                            class="mt-2 mb-2 w-full max-w-xs h-32 object-cover rounded border">
                    @endif
                    <input type="file" name="featured_image" accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep the current image.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Social Sharing Image</label>
                    <input type="file" name="social_image" accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6 space-y-4">
                <h2 class="text-lg font-semibold">Gallery Images</h2>
                @if ($pkg && count($pkg->gallery_images ?? []))
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($pkg->gallery_images as $index => $image)
                            @if (\Illuminate\Support\Facades\Storage::disk('public')->exists($image))
                                <div class="border rounded-lg p-2">
                                    <img src="{{ asset('storage/' . $image) }}" alt="gallery"
                                        class="w-full h-24 object-cover rounded mb-2">
                                    <input type="text" name="gallery_captions[{{ $image }}]"
                                        value="{{ old('gallery_captions.' . $image, $pkg->gallery_meta[$index] ?? '') }}"
                                        placeholder="Caption" class="w-full text-xs rounded-md border-gray-300 mb-1">
                                    <label class="flex items-center text-xs text-red-600">
                                        <input type="checkbox" name="remove_gallery[]" value="{{ $image }}"
                                            class="rounded border-gray-300 mr-1"> Remove
                                    </label>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endif
                <div>
                    <label class="block text-sm font-medium text-gray-700">Add Gallery Images</label>
                    <input type="file" name="gallery_images[]" multiple accept="image/*"
                        class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                </div>
            </div>
        </div>
    </div>

    {{-- SEO --}}
    <div x-show="tab === 'seo'" x-cloak>
        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <h2 class="text-lg font-semibold">SEO &amp; Social</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700">SEO Title</label>
                <input type="text" name="seo_title" value="{{ old('seo_title', $pkg->seo_title ?? '') }}"
                    placeholder="Defaults to package title"
                    class="mt-1 block w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Meta Description</label>
                <textarea name="meta_description" rows="3" placeholder="Defaults to short description"
                    class="mt-1 block w-full rounded-md border-gray-300">{{ old('meta_description', $pkg->meta_description ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Meta Keywords</label>
                <input type="text" name="meta_keywords" value="{{ old('meta_keywords', $pkg->meta_keywords ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Canonical URL</label>
                <input type="text" name="canonical_url" value="{{ old('canonical_url', $pkg->canonical_url ?? '') }}"
                    class="mt-1 block w-full rounded-md border-gray-300">
            </div>
        </div>
    </div>

    {{-- MORE --}}
    <div x-show="tab === 'more'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow p-6 space-y-4">
            <h2 class="text-lg font-semibold">Additional Information</h2>
            <div>
                <label class="block text-sm font-medium text-gray-700">Important Notes</label>
                <textarea name="important_notes" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('important_notes', $pkg->important_notes ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Travel Requirements</label>
                <textarea name="travel_requirements" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('travel_requirements', $pkg->travel_requirements ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Cancellation Policy</label>
                <textarea name="cancellation_policy" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('cancellation_policy', $pkg->cancellation_policy ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Booking Conditions</label>
                <textarea name="booking_conditions" rows="3" class="mt-1 block w-full rounded-md border-gray-300">{{ old('booking_conditions', $pkg->booking_conditions ?? '') }}</textarea>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-center mb-4">
                <h2 class="text-lg font-semibold">Frequently Asked Questions</h2>
                <button type="button" onclick="addFaqRow()"
                    class="text-indigo-600 hover:text-indigo-800 font-medium">+ Add FAQ</button>
            </div>
            <div id="faq-list" class="space-y-3">
                @foreach ($faqRows as $i => $faq)
                    <div class="border rounded-lg p-3 bg-gray-50" data-faq-row>
                        <input type="text" name="faqs[{{ $i }}][question]" value="{{ $faq['question'] ?? '' }}"
                            placeholder="Question" class="w-full rounded-md border-gray-300 mb-2">
                        <textarea name="faqs[{{ $i }}][answer]" rows="2" placeholder="Answer"
                            class="w-full rounded-md border-gray-300">{{ $faq['answer'] ?? '' }}</textarea>
                        <button type="button" onclick="this.closest('[data-faq-row]').remove()"
                            class="text-red-600 text-sm mt-2">Remove</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="mt-6 flex justify-end space-x-3">
        <a href="{{ route('admin.packages.index') }}"
            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            {{ $pkg ? 'Update Package' : 'Create Package' }}
        </button>
    </div>
</form>

<script>
    let itineraryCounter = {{ count($itineraryRows) }};
    let faqCounter = {{ count($faqRows) }};

    function filterDestinations(term) {
        term = (term || '').toLowerCase();
        document.querySelectorAll('#destList .dest-option').forEach(function (el) {
            el.style.display = el.dataset.name.includes(term) ? '' : 'none';
        });
    }

    function addItineraryRow() {
        const list = document.getElementById('itinerary-list');
        const i = itineraryCounter++;
        const div = document.createElement('div');
        div.className = 'itinerary-row border rounded-lg p-4 bg-gray-50';
        div.setAttribute('data-row', '');
        div.innerHTML = `
            <div class="flex justify-between items-center mb-3">
                <h4 class="font-medium">Day <span class="day-num"></span></h4>
                <div class="flex gap-3 text-sm">
                    <button type="button" onclick="moveItinerary(this,-1)" class="text-gray-600 hover:text-gray-900" title="Move up">↑</button>
                    <button type="button" onclick="moveItinerary(this,1)" class="text-gray-600 hover:text-gray-900" title="Move down">↓</button>
                    <button type="button" onclick="removeItinerary(this)" class="text-red-600 hover:text-red-800">Remove</button>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                <input type="text" name="itinerary[${i}][title]" placeholder="Day title" class="md:col-span-2 rounded-md border-gray-300">
                <input type="text" name="itinerary[${i}][location]" placeholder="Location / destination" class="rounded-md border-gray-300">
                <input type="text" name="itinerary[${i}][accommodation]" placeholder="Accommodation" class="rounded-md border-gray-300">
                <textarea name="itinerary[${i}][description]" rows="2" placeholder="Description" class="md:col-span-2 rounded-md border-gray-300"></textarea>
                <input type="text" name="itinerary[${i}][activities]" placeholder="Optional activities" class="rounded-md border-gray-300">
                <input type="text" name="itinerary[${i}][meals]" placeholder="Optional meals" class="rounded-md border-gray-300">
            </div>`;
        list.appendChild(div);
        renumberItinerary();
    }

    function moveItinerary(btn, dir) {
        const row = btn.closest('[data-row]');
        const list = document.getElementById('itinerary-list');
        const rows = Array.from(list.querySelectorAll('[data-row]'));
        const idx = rows.indexOf(row);
        if (dir === -1 && idx > 0) {
            list.insertBefore(row, rows[idx - 1]);
        } else if (dir === 1 && idx < rows.length - 1) {
            list.insertBefore(rows[idx + 1], row);
        }
        renumberItinerary();
    }

    function removeItinerary(btn) {
        btn.closest('[data-row]').remove();
        renumberItinerary();
    }

    function renumberItinerary() {
        document.querySelectorAll('#itinerary-list [data-row] .day-num').forEach(function (el, index) {
            el.textContent = index + 1;
        });
    }

    function addFaqRow() {
        const list = document.getElementById('faq-list');
        const i = faqCounter++;
        const div = document.createElement('div');
        div.className = 'border rounded-lg p-3 bg-gray-50';
        div.setAttribute('data-faq-row', '');
        div.innerHTML = `
            <input type="text" name="faqs[${i}][question]" placeholder="Question" class="w-full rounded-md border-gray-300 mb-2">
            <textarea name="faqs[${i}][answer]" rows="2" placeholder="Answer" class="w-full rounded-md border-gray-300"></textarea>
            <button type="button" onclick="this.closest('[data-faq-row]').remove()" class="text-red-600 text-sm mt-2">Remove</button>`;
        list.appendChild(div);
    }
</script>
