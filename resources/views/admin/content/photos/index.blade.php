@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Photo Gallery</h1>
        <a href="{{ route('admin.photos.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Upload Photo
        </a>
    </div>

    <!-- Category Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.photos.index') }}"
                class="px-4 py-2 rounded-md {{ !request('category') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All</a>
            @foreach ($categories as $cat)
                <a href="{{ route('admin.photos.index', ['category' => $cat]) }}"
                    class="px-4 py-2 rounded-md {{ request('category') == $cat ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $cat }}</a>
            @endforeach
        </div>
    </div>

    <!-- Photos Grid -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
        @foreach ($photos as $photo)
            <div class="bg-white rounded-lg shadow overflow-hidden {{ $photo->trashed() ? 'opacity-50' : '' }}">
                <img src="{{ $photo->thumbnail_url }}" class="w-full h-40 object-cover" alt="{{ $photo->title }}">
                <div class="p-3">
                    <h3 class="font-medium text-sm truncate">{{ $photo->title }}</h3>
                    <p class="text-xs text-gray-500">{{ $photo->category ?? 'Uncategorized' }}</p>
                    <div class="flex justify-between items-center mt-2">
                        <div class="flex space-x-1">
                            @if ($photo->is_featured)
                                <span class="text-xs text-yellow-500">⭐</span>
                            @endif
                            @if ($photo->is_active)
                                <span class="text-xs text-green-500">✓</span>
                            @endif
                        </div>
                        <div class="flex space-x-2">
                            @if (!$photo->trashed())
                                <a href="{{ route('admin.photos.edit', $photo) }}"
                                    class="text-indigo-600 text-xs hover:text-indigo-900">Edit</a>
                                <form action="{{ route('admin.photos.destroy', $photo) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 text-xs hover:text-red-900">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.photos.restore', $photo->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 text-xs">Restore</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">{{ $photos->links() }}</div>
@endsection
