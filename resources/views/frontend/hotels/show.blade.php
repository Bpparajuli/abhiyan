@extends('layouts.app')

@section('title', $hotel->name . ' — ' . content('site.name', 'Abhiyan'))
@section('meta_description', Str::limit($hotel->description, 155))

@section('content')
    <div class="bg-brand-offwhite min-h-screen">
        <!-- Full-Bleed Hero Banner -->
        <section class="relative min-h-[420px] sm:min-h-[480px] flex items-end bg-brand-dark overflow-hidden">
            <img src="{{ $hotel->featured_image_url }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $hotel->name }}">
            <div class="absolute inset-0 ab-scrim-hero"></div>
            <div class="relative z-10 max-w-[1380px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 text-white">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-ivory/80 mb-5">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span>/</span>
                    <a href="{{ route('hotels.index') }}" class="hover:text-white">Hotels</a>
                    <span>/</span>
                    <span class="text-brand-ivory font-medium">{{ $hotel->name }}</span>
                </nav>
                <div class="flex items-center gap-2 mb-3">
                    <span class="bg-brand-secondary text-white text-xs font-bold px-3 py-1 rounded-full tabular-nums">★ {{ $hotel->star_rating }}.0 Star Stay</span>
                    @if ($hotel->is_featured)
                        <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full">Featured</span>
                    @endif
                </div>
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold ab-text-shadow leading-tight">{{ $hotel->name }}</h1>
                <p class="text-brand-ivory/90 mt-2 text-base sm:text-lg ab-text-shadow">{{ $hotel->address ? $hotel->address . ', ' : '' }}{{ $hotel->city }}, {{ $hotel->country }}</p>
            </div>
        </section>

        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-8">
                    <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-4">About This Stay</h2>
                        <p class="text-brand-dark/90 leading-relaxed whitespace-pre-line text-[15px] max-w-[72ch]">{{ $hotel->description }}</p>
                    </section>

                    @if (is_array($hotel->amenities) && count($hotel->amenities))
                        <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                            <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-5">Amenities &amp; Comforts</h2>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach ($hotel->amenities as $amenity)
                                    <div class="flex items-center gap-2.5 bg-brand-offwhite border border-brand-primary/10 rounded-xl px-4 py-3 text-sm font-medium text-brand-primary capitalize">
                                        <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                        <span>{{ $amenity }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <!-- Sticky Booking Sidebar -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl border-2 border-brand-primary/20 shadow-xl p-6 space-y-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Nightly Rate</p>
                            <div class="flex items-baseline gap-1.5 tabular-nums">
                                <span class="font-serif text-4xl font-bold text-brand-primary">${{ number_format($hotel->base_price_per_night) }}</span>
                                <span class="text-sm text-brand-muted">/ night</span>
                            </div>
                            <p class="text-xs text-brand-muted mt-1">{{ $hotel->city }}, {{ $hotel->country }}</p>
                        </div>

                        <div class="space-y-2.5 pt-4 border-t border-brand-primary/10">
                            <button type="button" onclick="window.addToCart('hotel', {{ $hotel->id }}, this)"
                                class="w-full ab-btn-primary !rounded-xl !py-3.5 text-base">
                                Add to Cart — Book Stay
                            </button>
                            <a href="{{ route('contact.index') }}" class="w-full ab-btn-outline !rounded-xl !py-3">
                                Ask About Availability
                            </a>
                        </div>

                        <ul class="pt-4 border-t border-brand-primary/10 space-y-2 text-xs text-brand-muted">
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Handpicked by Abhiyan travel specialists</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Seamless transfer &amp; trek bundle options</li>
                        </ul>
                    </div>
                </aside>
            </div>

            @if (isset($nearbyHotels) && $nearbyHotels->isNotEmpty())
                <section class="mt-16" x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">More Stays to Explore</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous stay" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next stay" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-3">
                        @foreach ($nearbyHotels as $near)
                            <article class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-[330px] overflow-hidden flex flex-col snap-start !rounded-2xl group">
                                <a href="{{ route('hotels.show', $near->slug) }}" class="relative h-44 overflow-hidden block">
                                    <img src="{{ $near->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $near->name }}" loading="lazy">
                                    <span class="absolute top-3 right-3 bg-white/95 text-brand-primary text-xs font-bold px-2.5 py-0.5 rounded-full">★ {{ $near->star_rating }}.0</span>
                                </a>
                                <div class="p-5 flex-1 flex flex-col justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-brand-accent font-semibold">{{ $near->city }}</p>
                                        <h3 class="font-serif text-xl text-brand-primary">{{ $near->name }}</h3>
                                    </div>
                                    <div class="pt-3 border-t border-brand-primary/10 flex items-center justify-between">
                                        <span class="font-bold text-brand-primary tabular-nums">${{ number_format($near->base_price_per_night) }}<span class="text-xs font-normal text-brand-muted">/nt</span></span>
                                        <a href="{{ route('hotels.show', $near->slug) }}" class="text-brand-accent text-sm font-semibold hover:text-brand-primary">View →</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
@endsection
