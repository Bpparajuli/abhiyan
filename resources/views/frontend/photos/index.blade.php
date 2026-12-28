@extends('layouts.app')

@section('title', 'Photo Gallery')
@section('meta_description', 'Explore our collection of travel photos from around the world.')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ content('photos.title') }}</h1>
            <p class="text-gray-600 mb-8">Beautiful moments captured from our travels</p>

            <!-- Category Filter -->
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="{{ route('photos.index') }}"
                    class="px-4 py-2 rounded-full {{ !request('category') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-indigo-500 hover:text-white transition">
                    All
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('photos.index', ['category' => $cat]) }}"
                        class="px-4 py-2 rounded-full {{ request('category') == $cat ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-indigo-500 hover:text-white transition">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Masonry Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($photos as $photo)
                    <div class="relative group cursor-pointer overflow-hidden rounded-lg shadow-lg">
                        <img src="{{ $photo->thumbnail_url }}"
                            class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110"
                            alt="{{ $photo->title }}">
                        <div
                            class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <a href="{{ route('photos.show', $photo->id) }}"
                                class="bg-white text-gray-900 px-4 py-2 rounded-lg hover:bg-gray-100">View Details</a>
                        </div>
                        @if ($photo->is_featured)
                            <div class="absolute top-2 left-2 bg-yellow-500 text-white text-xs px-2 py-1 rounded">Featured
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mt-8">{{ $photos->links() }}</div>
        </div>
    </div>
@endsection
