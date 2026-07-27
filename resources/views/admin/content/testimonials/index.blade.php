@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Testimonials</h1>
        <a href="{{ route('admin.testimonials.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Testimonial
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex space-x-2">
            <a href="{{ route('admin.testimonials.index') }}"
                class="px-4 py-2 rounded-md {{ !request('filter') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All</a>
            <a href="{{ route('admin.testimonials.index', ['filter' => 'pending']) }}"
                class="px-4 py-2 rounded-md {{ request('filter') == 'pending' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Pending
                Approval</a>
            <a href="{{ route('admin.testimonials.index', ['filter' => 'approved']) }}"
                class="px-4 py-2 rounded-md {{ request('filter') == 'approved' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Approved</a>
        </div>
    </div>

    <!-- Testimonials Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($testimonials as $testimonial)
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex items-start justify-between">
                    <div class="flex items-center space-x-3">
                        @if ($testimonial->customer_photo)
                            <img src="{{ $testimonial->customer_photo_url }}" class="w-12 h-12 rounded-full object-cover">
                        @else
                            <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-xl">👤
                            </div>
                        @endif
                        <div>
                            <h3 class="font-semibold">{{ $testimonial->customer_name }}</h3>
                            <p class="text-sm text-gray-500">{{ $testimonial->location ?? 'No location' }}</p>
                            <div class="text-yellow-400 text-sm">{{ $testimonial->rating_stars }}</div>
                        </div>
                    </div>
                    <div class="text-right">
                        @if (!$testimonial->is_approved)
                            <form action="{{ route('admin.testimonials.approve', $testimonial) }}" method="POST"
                                class="inline">
                                @csrf
                                <button type="submit"
                                    class="bg-green-600 text-white px-3 py-1 rounded text-sm hover:bg-green-700">Approve</button>
                            </form>
                        @else
                            <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Approved</span>
                        @endif
                        @if ($testimonial->is_featured)
                            <span class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800 ml-1">Featured</span>
                        @endif
                    </div>
                </div>
                <p class="text-gray-600 mt-4 italic">"{{ Str::limit($testimonial->testimonial, 200) }}"</p>
                <div class="mt-4 flex justify-end space-x-2">
                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}"
                        class="text-indigo-600 hover:text-indigo-900">Edit</a>
                    <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" class="inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900"
                            onclick="return confirm('Delete this testimonial?')">Delete</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $testimonials->links() }}</div>
@endsection
