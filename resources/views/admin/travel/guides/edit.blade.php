@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Guide: {{ $guide->name }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.guides.update', $guide) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Basic Information</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Full Name *</label>
                            <input type="text" name="name" required value="{{ old('name', $guide->name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Email</label>
                                <input type="email" name="email" value="{{ old('email', $guide->email) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Phone</label>
                                <input type="text" name="phone" value="{{ old('phone', $guide->phone) }}"
                                    class="mt-1 block w-full rounded-md border-gray-300">
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Biography *</label>
                            <textarea name="bio" rows="5" required class="mt-1 block w-full rounded-md border-gray-300">{{ old('bio', $guide->bio) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Professional Details</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Years of Experience</label>
                            <input type="number" name="years_experience" min="0" max="50"
                                value="{{ old('years_experience', $guide->years_experience) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Daily Rate (USD) *</label>
                            <input type="number" name="daily_rate" step="0.01" required
                                value="{{ old('daily_rate', $guide->daily_rate) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Hourly Rate (USD)</label>
                            <input type="number" name="hourly_rate" step="0.01"
                                value="{{ old('hourly_rate', $guide->hourly_rate) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Languages Spoken</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($allLanguages as $language)
                            <label class="flex items-center">
                                <input type="checkbox" name="languages[]" value="{{ $language }}"
                                    @checked(in_array($language, old('languages', $guide->languages ?? []))) class="rounded border-gray-300">
                                <span class="ml-2 text-sm">{{ $language }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Specializations</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach ($allSpecializations as $specialization)
                            <label class="flex items-center">
                                <input type="checkbox" name="specializations[]" value="{{ $specialization }}"
                                    @checked(in_array($specialization, old('specializations', $guide->specializations ?? []))) class="rounded border-gray-300">
                                <span class="ml-2 text-sm">{{ $specialization }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Profile Image</h2>
                    @if ($guide->profile_image)
                        <div class="mb-3">
                            <img src="{{ $guide->profile_image_url }}" class="w-32 h-32 object-cover rounded-full mb-2">
                            <p class="text-xs text-gray-500">Current image</p>
                        </div>
                    @endif
                    <input type="file" name="profile_image" accept="image/*" class="mt-1 block w-full text-sm">
                    <p class="text-xs text-gray-500 mt-1">Leave empty to keep current image</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Portfolio Images</h2>
                    @if ($guide->portfolio_images)
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            @foreach ($guide->portfolio_images as $image)
                                <img src="{{ Storage::url($image) }}" class="w-full h-20 object-cover rounded">
                            @endforeach
                        </div>
                    @endif
                    <input type="file" name="portfolio_images[]" multiple accept="image/*"
                        class="mt-1 block w-full text-sm">
                    <p class="text-xs text-gray-500 mt-1">Upload new images to replace current ones</p>
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Status</h2>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $guide->is_active))
                                class="rounded">
                            <span class="ml-2">Active (visible on website)</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $guide->is_featured))
                                class="rounded">
                            <span class="ml-2">Featured (show on homepage)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.guides.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Guide</button>
        </div>
    </form>
@endsection
