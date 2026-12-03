@php($dest = $destination ?? null)

<form method="POST"
    action="{{ $dest ? route('admin.destinations.update', $dest) : route('admin.destinations.store') }}"
    enctype="multipart/form-data">
    @csrf
    @if ($dest)
        @method('PUT')
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Destination Name *</label>
                        <input type="text" name="name" required value="{{ old('name', $dest->name ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">URL Slug</label>
                        <input type="text" name="slug" value="{{ old('slug', $dest->slug ?? '') }}"
                            placeholder="Auto-generated from name if left empty"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Parent Destination</label>
                            <select name="parent_id"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">— None (top level) —</option>
                                @foreach ($parentOptions as $option)
                                    <option value="{{ $option['id'] }}" @selected((string) old('parent_id', $dest->parent_id ?? '') === (string) $option['id'])>
                                        {{ str_repeat('— ', $option['depth']) }}{{ $option['name'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Type</label>
                            <select name="type"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select type</option>
                                @foreach (['country' => 'Country', 'city' => 'City', 'region' => 'Region', 'area' => 'Area', 'island' => 'Island', 'other' => 'Other'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('type', $dest->type ?? '') === $value)>{{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Classification</label>
                            <select name="classification"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">Select classification</option>
                                <option value="domestic" @selected(old('classification', $dest->classification ?? '') === 'domestic')>Domestic</option>
                                <option value="international" @selected(old('classification', $dest->classification ?? '') === 'international')>International</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Country Code</label>
                            <input type="text" name="country_code" maxlength="8"
                                value="{{ old('country_code', $dest->country_code ?? '') }}" placeholder="e.g. NP"
                                class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Short Description</label>
                        <textarea name="short_description" rows="3"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('short_description', $dest->short_description ?? '') }}</textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Full Description</label>
                        <textarea name="full_description" rows="8"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('full_description', $dest->full_description ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">SEO</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SEO Title</label>
                        <input type="text" name="seo_title" value="{{ old('seo_title', $dest->seo_title ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SEO Description</label>
                        <textarea name="seo_description" rows="2"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">{{ old('seo_description', $dest->seo_description ?? '') }}</textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">SEO Keywords</label>
                        <input type="text" name="seo_keywords" value="{{ old('seo_keywords', $dest->seo_keywords ?? '') }}"
                            class="mt-1 block w-full rounded-md border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Images</h2>
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Featured Image</label>
                        @if ($dest && $dest->featured_image)
                            <img src="{{ $dest->featured_image_url }}" alt="{{ $dest->name }}"
                                class="mt-2 mb-2 w-full h-32 object-cover rounded border">
                        @endif
                        <input type="file" name="featured_image" accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Gallery Images</label>
                        @if ($dest && count($dest->gallery_images ?? []))
                            <div class="space-y-2 mt-2 mb-2">
                                @foreach ($dest->gallery_images as $image)
                                    @if (\Illuminate\Support\Facades\Storage::disk('public')->exists($image))
                                        <label class="flex items-center gap-2">
                                            <img src="{{ asset('storage/' . $image) }}" alt="gallery"
                                                class="w-14 h-12 object-cover rounded border">
                                            <input type="checkbox" name="remove_gallery[]" value="{{ $image }}"
                                                class="rounded border-gray-300">
                                            <span class="text-xs text-gray-500">Remove</span>
                                        </label>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                        <input type="file" name="gallery_images[]" multiple accept="image/*"
                            class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Settings</h2>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Display Order</label>
                        <input type="number" name="display_order" min="0"
                            value="{{ old('display_order', $dest->display_order ?? 0) }}"
                            class="mt-1 block w-full rounded-md border-gray-300">
                    </div>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $dest->is_active ?? true))
                            class="rounded border-gray-300 text-indigo-600">
                        <span class="ml-2 text-sm text-gray-700">Active</span>
                    </label>
                    <label class="flex items-center">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $dest->is_featured ?? false))
                            class="rounded border-gray-300 text-indigo-600">
                        <span class="ml-2 text-sm text-gray-700">Featured</span>
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-6 flex justify-end space-x-3">
        <a href="{{ route('admin.destinations.index') }}"
            class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
            {{ $dest ? 'Update Destination' : 'Create Destination' }}
        </button>
    </div>
</form>
