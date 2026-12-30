@extends('layouts.app')

@section('title', 'Photo Gallery')
@section('meta_description', 'Explore our collection of travel photos from around the world.')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ content('photos.title') }}</h1>
            <p class="text-gray-600 mb-8">Beautiful moments captured from our travels</p>

            <!-- Category Filter -->
            <div class="flex flex-wrap gap-2 mb-8">
                <a href="{{ route('photos.index') }}"
                    class="px-4 py-2 rounded-full {{ !request('category') ? 'bg-brand-primary text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-brand-accent hover:text-white transition">
                    All
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('photos.index', ['category' => $cat]) }}"
                        class="px-4 py-2 rounded-full {{ request('category') == $cat ? 'bg-brand-primary text-white' : 'bg-gray-200 text-gray-700' }} hover:bg-brand-accent hover:text-white transition">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>

            <!-- Masonry Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                @foreach ($photos as $photo)
                    <a href="{{ route('photos.show', $photo->id) }}"
                        class="block relative group overflow-hidden ab-carousel-card-light !rounded-2xl">
                        <img src="{{ $photo->thumbnail_url }}"
                            class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-105"
                            alt="{{ $photo->title }}" loading="lazy">
                        <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-4">
                            <span class="font-serif text-lg text-white ab-text-shadow leading-snug">{{ $photo->title }}</span>
                            <span class="text-xs text-brand-ivory/85 mt-1">View Details →</span>
                        </div>
                        @if ($photo->is_featured)
                            <div class="absolute top-2.5 left-2.5 bg-brand-secondary text-white text-[11px] font-semibold px-2.5 py-0.5 rounded-full">Featured</div>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="mt-8">{{ $photos->links() }}</div>
        </div>
    </div>
@endsection
