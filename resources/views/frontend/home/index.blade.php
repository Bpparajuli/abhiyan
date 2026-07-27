@extends('layouts.app')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-cover bg-center h-screen" style="background-image: url('{{ asset('images/hero-bg.jpg') }}')">
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="relative container mx-auto px-4 h-full flex items-center">
            <div class="text-white max-w-2xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">Explore the World with Us</h1>
                <p class="text-xl mb-8">Discover amazing destinations, book your dream vacation, and create memories that
                    last a lifetime.</p>
                <div class="flex space-x-4">
                    <a href="{{ route('packages.index') }}"
                        class="bg-indigo-600 hover:bg-indigo-700 px-6 py-3 rounded-lg font-semibold">Explore Packages</a>
                    <a href="{{ route('contact.index') }}"
                        class="bg-transparent border-2 border-white hover:bg-white hover:text-gray-900 px-6 py-3 rounded-lg font-semibold transition">Contact
                        Us</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Packages -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Featured Packages</h2>
                <p class="text-gray-600 mt-2">Our most popular travel packages</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($featuredPackages as $package)
                    <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                        <img src="{{ $package->featured_image_url }}" class="w-full h-48 object-cover"
                            alt="{{ $package->name }}">
                        <div class="p-6">
                            <h3 class="text-xl font-semibold mb-2">{{ $package->name }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($package->short_description, 100) }}</p>
                            <div class="flex justify-between items-center">
                                <span
                                    class="text-2xl font-bold text-indigo-600">${{ number_format($package->final_price) }}</span>
                                <a href="{{ route('packages.show', $package->slug) }}"
                                    class="bg-indigo-600 text-white px-4 py-2 rounded hover:bg-indigo-700">View Details</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Featured Hotels -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Luxury Hotels</h2>
                <p class="text-gray-600 mt-2">Stay at the best accommodations</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ($featuredHotels as $hotel)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="{{ $hotel->featured_image_url }}" class="w-full h-48 object-cover"
                            alt="{{ $hotel->name }}">
                        <div class="p-4">
                            <div class="text-yellow-500 text-sm mb-1">{!! $hotel->star_display !!}</div>
                            <h3 class="font-semibold">{{ $hotel->name }}</h3>
                            <p class="text-gray-600 text-sm">{{ $hotel->city }}, {{ $hotel->country }}</p>
                            <div class="mt-2 flex justify-between items-center">
                                <span
                                    class="text-lg font-bold text-indigo-600">${{ number_format($hotel->base_price_per_night) }}/night</span>
                                <a href="{{ route('hotels.show', $hotel->slug) }}"
                                    class="text-indigo-600 hover:text-indigo-800">View →</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="py-16 bg-gray-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">What Our Customers Say</h2>
                <p class="text-gray-600 mt-2">Real experiences from real travelers</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($testimonials as $testimonial)
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="text-yellow-500 mb-2">{{ $testimonial->rating_stars }}</div>
                        <p class="text-gray-600 italic">"{{ Str::limit($testimonial->testimonial, 150) }}"</p>
                        <div class="mt-4 flex items-center">
                            <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-lg">
                                {{ substr($testimonial->customer_name, 0, 1) }}
                            </div>
                            <div class="ml-3">
                                <p class="font-semibold">{{ $testimonial->customer_name }}</p>
                                <p class="text-sm text-gray-500">{{ $testimonial->location ?? 'Traveler' }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Recent Blog Posts -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Travel Blog</h2>
                <p class="text-gray-600 mt-2">Tips, guides, and travel inspiration</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach ($recentBlogs as $blog)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <img src="{{ $blog->featured_image_url }}" class="w-full h-48 object-cover"
                            alt="{{ $blog->title }}">
                        <div class="p-6">
                            <div class="text-sm text-gray-500 mb-2">{{ $blog->published_at->format('M d, Y') }}</div>
                            <h3 class="text-xl font-semibold mb-2">{{ $blog->title }}</h3>
                            <p class="text-gray-600 mb-4">{{ Str::limit($blog->excerpt, 100) }}</p>
                            <a href="{{ route('blog.show', $blog->slug) }}"
                                class="text-indigo-600 hover:text-indigo-800">Read More →</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
