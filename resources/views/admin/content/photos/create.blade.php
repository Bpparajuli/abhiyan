@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Upload New Photo</h1>
    </div>

    <form method="POST" action="{{ route('admin.photos.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Photo Title *</label>
                            <input type="text" name="title" required
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="3" class="mt-1 block w-full rounded-md border-gray-300"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <input type="text" name="location" class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="Where was this photo taken?">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Photographer Name</label>
                            <input type="text" name="photographer_name"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Photo File</h2>
                    @include('admin.content.partials._gallery-field', [
                        'name' => 'image',
                        'hint' => 'Select from gallery or upload a new image (max 5MB, JPG/PNG/WebP).',
                    ])
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Category</label>
                            <select name="category" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">Select Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat }}">{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Price (USD)</label>
                            <input type="number" name="price" step="0.01"
                                class="mt-1 block w-full rounded-md border-gray-300"
                                placeholder="Leave empty for inquiry only">
                        </div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" class="rounded">
                            <span class="ml-2">Feature this photo</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" checked class="rounded">
                            <span class="ml-2">Active (visible on website)</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.photos.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Upload
                Photo</button>
        </div>
    </form>
@endsection
