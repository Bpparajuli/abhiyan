@extends('layouts.app')

@section('title', $destination->seo_title ?: $destination->name)
@section('meta_description', $destination->seo_description ?: \Illuminate\Support\Str::limit($destination->short_description ?? $destination->name, 155))

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <nav class="text-sm text-gray-500 mb-4">
                <a href="{{ route('home') }}" class="hover:text-indigo-600">Home</a>
                <span class="mx-2">/</span>
                <a href="{{ route('destinations.index') }}" class="hover:text-indigo-600">Destinations</a>
                @if ($parent)
                    <span class="mx-2">/</span>
                    <a href="{{ route('destinations.show', $parent->slug) }}"
                        class="hover:text-indigo-600">{{ $parent->name }}</a>
                @endif
                <span class="mx-2">/</span>
                <span class="text-gray-700">{{ $destination->name }}</span>
            </nav>

            <div class="bg-white rounded-lg shadow overflow-hidden mb-8">
                <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}"
                    class="w-full h-72 object-cover">
                <div class="p-6">
                    <div class="flex items-center gap-3">
                        <h1 class="text-3xl font-bold text-gray-900">{{ $destination->name }}</h1>
                        @if ($destination->classification)
                            <span
                                class="text-xs px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 capitalize">{{ $destination->classification }}</span>
                        @endif
                    </div>
                    @if ($destination->short_description)
                        <p class="text-gray-700 mt-3">{{ $destination->short_description }}</p>
                    @endif
                    @if ($destination->full_description)
                        <div class="text-gray-700 leading-relaxed mt-4 whitespace-pre-line">
                            {{ $destination->full_description }}</div>
                    @endif

                    @if (count($destination->gallery_image_urls))
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-2 mt-4">
                            @foreach ($destination->gallery_image_urls as $image)
                                <img src="{{ $image }}" alt="{{ $destination->name }}"
                                    class="w-full h-24 object-cover rounded" loading="lazy">
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if ($children->isNotEmpty())
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-900 mb-4">Places in {{ $destination->name }}</h2>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        @foreach ($children as $child)
                            <a href="{{ route('destinations.show', $child->slug) }}"
                                class="relative rounded-lg overflow-hidden shadow group h-32">
                                <img src="{{ $child->featured_image_url }}" alt="{{ $child->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                    loading="lazy">
                                <div class="absolute inset-0 bg-black/40 flex items-end p-3">
                                    <span class="text-white font-semibold text-sm">{{ $child->name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Packages in {{ $destination->name }}</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse ($packages as $package)
                        <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                            <img src="{{ $package->featured_image_url }}" class="w-full h-44 object-cover"
                                alt="{{ $package->name }}" loading="lazy">
                            <div class="p-5">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $package->name }}</h3>
                                <p class="text-sm text-gray-500 mt-1">{{ $package->duration_days }} days</p>
                                <p class="text-indigo-600 font-bold mt-2">
                                    @if ($package->is_price_on_request)
                                        Price on request
                                    @else
                                        {{ $package->currency }} {{ number_format($package->final_price) }}
                                    @endif
                                </p>
                                <a href="{{ route('packages.show', $package->slug) }}"
                                    class="text-indigo-600 text-sm hover:text-indigo-800 mt-2 inline-block">View Details →</a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-full text-center text-gray-500 py-8">No packages available for this destination yet.</div>
                    @endforelse
                </div>
                <div class="mt-6">{{ $packages->links() }}</div>
            </div>
        </div>
    </div>
@endsection
