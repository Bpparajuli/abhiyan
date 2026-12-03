@extends('layouts.app')

@section('title', 'Destinations')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">Explore Destinations</h1>
                <p class="text-gray-600 mt-2">Discover the places we travel to across Nepal and around the world.</p>
            </div>

            @if ($featured->isNotEmpty())
                <div class="mb-10">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Featured Destinations</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($featured as $destination)
                            <a href="{{ route('destinations.show', $destination->slug) }}"
                                class="relative rounded-lg overflow-hidden shadow group h-40">
                                <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    loading="lazy">
                                <div class="absolute inset-0 bg-black/40 flex items-end p-3">
                                    <span class="text-white font-semibold">{{ $destination->name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($destinations as $destination)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <a href="{{ route('destinations.show', $destination->slug) }}">
                            <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}"
                                class="w-full h-44 object-cover" loading="lazy">
                        </a>
                        <div class="p-5">
                            <div class="flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-gray-900">
                                    <a href="{{ route('destinations.show', $destination->slug) }}"
                                        class="hover:text-indigo-600">{{ $destination->name }}</a>
                                </h2>
                                @if ($destination->classification)
                                    <span
                                        class="text-xs px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 capitalize">{{ $destination->classification }}</span>
                                @endif
                            </div>
                            @if ($destination->short_description)
                                <p class="text-sm text-gray-600 mt-2">{{ Str::limit($destination->short_description, 110) }}</p>
                            @endif

                            @if ($destination->children->isNotEmpty())
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @foreach ($destination->children as $child)
                                        <a href="{{ route('destinations.show', $child->slug) }}"
                                            class="text-xs bg-gray-100 hover:bg-indigo-50 text-gray-700 hover:text-indigo-700 px-2 py-1 rounded">
                                            {{ $child->name }}
                                        </a>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center text-gray-500 py-12">No destinations available yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
