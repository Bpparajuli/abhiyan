@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Testimonial</h1>
    </div>

    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Customer Name *</label>
                            <input type="text" name="customer_name" required
                                value="{{ old('customer_name', $testimonial->customer_name) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Location</label>
                            <input type="text" name="location" value="{{ old('location', $testimonial->location) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Rating *</label>
                            <select name="rating" required class="mt-1 block w-full rounded-md border-gray-300">
                                @for ($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}" @selected(old('rating', $testimonial->rating) == $i)>{{ $i }}
                                        Star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Testimonial *</label>
                            <textarea name="testimonial" rows="5" required class="mt-1 block w-full rounded-md border-gray-300">{{ old('testimonial', $testimonial->testimonial) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Customer Photo</h2>
                    @if ($testimonial->customer_photo)
                        <div class="mb-3">
                            <img src="{{ $testimonial->customer_photo_url }}" class="w-24 h-24 rounded-full object-cover">
                        </div>
                    @endif
                    <input type="file" name="customer_photo" accept="image/*" class="mt-1 block w-full text-sm">
                </div>

                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Settings</h2>
                    <div class="space-y-2">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_approved" value="1" @checked(old('is_approved', $testimonial->is_approved))
                                class="rounded">
                            <span class="ml-2">Approved</span>
                        </label>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $testimonial->is_featured))
                                class="rounded">
                            <span class="ml-2">Feature on homepage</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.testimonials.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Testimonial</button>
        </div>
    </form>
@endsection
