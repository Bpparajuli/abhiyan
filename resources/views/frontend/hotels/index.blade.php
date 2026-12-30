@extends('layouts.app')

@section('title', content('hotels.title', 'Hotels & Stays') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $hasFilters = request()->hasAny(['q', 'city', 'star', 'max_price']);
    @endphp

    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('hotels.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">
                        Handpicked mountain lodges, heritage boutiques, and city stays across Nepal and beyond.
                    </p>
                </div>
                <div class="text-sm font-semibold text-brand-primary bg-white/80 border border-brand-primary/15 px-4 py-2 rounded-full tabular-nums">
                    {{ $hotels->total() }} {{ Str::plural('stay', $hotels->total()) }}
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 sm:p-6 mt-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search Hotels</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Hotel name or area..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">City</label>
                        <select name="city" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Cities</option>
                            @foreach ($cities as $city)
                                <option value="{{ $city }}" @selected(request('city') === $city)>{{ $city }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Star Rating</label>
                        <select name="star" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">Any Rating</option>
                            @foreach ([5, 4, 3, 2, 1] as $s)
                                <option value="{{ $s }}" @selected((string) request('star') === (string) $s)>{{ $s }} Star{{ $s > 1 ? 's' : '' }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Max / Night</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="e.g. 250"
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm tabular-nums">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Featured</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                            <option value="star_desc" @selected(request('sort') === 'star_desc')>Highest Rated</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-6 flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-brand-primary/10">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('hotels.index', request()->except('city', 'page')) }}"
                                class="px-3 py-1 rounded-full text-xs font-semibold transition {{ !request('city') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">All Cities</a>
                            @foreach ($cities->take(6) as $c)
                                <a href="{{ route('hotels.index', array_merge(request()->except('page'), ['city' => $c])) }}"
                                    class="px-3 py-1 rounded-full text-xs font-semibold transition {{ request('city') === $c ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">{{ $c }}</a>
                            @endforeach
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="ab-btn-primary !rounded-xl !py-2 !px-5 text-xs">Apply Filters</button>
                            <a href="{{ route('hotels.index') }}" class="ab-btn-outline !rounded-xl !py-2 !px-4 text-xs">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @if (isset($featuredHotels) && $featuredHotels->count() >= 2 && !$hasFilters)
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Featured Stays</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous hotel" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next hotel" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featuredHotels as $feat)
                            <a href="{{ route('hotels.show', $feat->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[85vw] sm:w-[360px] h-72 relative overflow-hidden group snap-start block">
                                <img src="{{ $feat->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $feat->name }}" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom"></div>
                                <span class="absolute top-4 right-4 bg-white/95 text-brand-primary text-xs font-bold px-2.5 py-1 rounded-full tabular-nums">
                                    ★ {{ $feat->star_rating }}.0
                                </span>
                                <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                                    <p class="text-xs text-brand-accent-light font-semibold uppercase tracking-wider mb-1">{{ $feat->city }}, {{ $feat->country }}</p>
                                    <h3 class="font-serif text-2xl ab-text-shadow">{{ $feat->name }}</h3>
                                    <p class="text-sm font-bold text-brand-ivory mt-1 tabular-nums">${{ number_format($feat->base_price_per_night) }} <span class="font-normal text-brand-ivory/80">/ night</span></p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                    <div class="mt-4 flex items-center justify-center gap-2" x-show="pageCount > 1" x-cloak>
                        <template x-for="i in pageCount" :key="i">
                            <button type="button" @click="goTo(i - 1)" :aria-label="'Slide ' + i"
                                class="ab-dot-light" :class="current === i - 1 ? 'is-active' : 'w-2'"></button>
                        </template>
                    </div>
                </section>
            @endif

            <section>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse ($hotels as $hotel)
                        <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                            <a href="{{ route('hotels.show', $hotel->slug) }}" class="relative h-56 overflow-hidden block">
                                <img src="{{ $hotel->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $hotel->name }}" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/50 via-transparent to-transparent"></div>
                                <span class="absolute top-4 right-4 bg-white/95 text-brand-primary text-xs font-bold px-2.5 py-1 rounded-full shadow-sm tabular-nums">
                                    ★ {{ $hotel->star_rating }}.0
                                </span>
                                @if ($hotel->is_featured)
                                    <span class="absolute top-4 left-4 bg-brand-secondary text-white text-[11px] font-bold px-2.5 py-1 rounded-full">Featured</span>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                                <div>
                                    <p class="text-xs font-semibold text-brand-accent uppercase tracking-wider mb-1">{{ $hotel->city }}, {{ $hotel->country }}</p>
                                    <h2 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition leading-snug mb-2">
                                        <a href="{{ route('hotels.show', $hotel->slug) }}">{{ $hotel->name }}</a>
                                    </h2>
                                    <p class="text-brand-muted text-sm line-clamp-2">{{ $hotel->description }}</p>
                                    @if (is_array($hotel->amenities) && count($hotel->amenities))
                                        <div class="flex flex-wrap gap-1.5 mt-3">
                                            @foreach (array_slice($hotel->amenities, 0, 3) as $amenity)
                                                <span class="text-[11px] bg-brand-beige text-brand-primary px-2.5 py-0.5 rounded-full font-medium capitalize">{{ $amenity }}</span>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex justify-between items-center gap-3">
                                    <div class="tabular-nums">
                                        <span class="text-2xl font-bold text-brand-primary">${{ number_format($hotel->base_price_per_night) }}</span>
                                        <span class="text-brand-muted text-xs">/ night</span>
                                    </div>
                                    <a href="{{ route('hotels.show', $hotel->slug) }}" class="ab-btn-primary !py-2 !px-5 text-xs">View Stay</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                            <p class="font-serif text-2xl text-brand-primary">No stays found</p>
                            <p class="text-sm text-brand-muted">Try adjusting your city, star rating, or price filter.</p>
                            <a href="{{ route('hotels.index') }}" class="ab-btn-outline !py-2 text-xs">Show All Hotels</a>
                        </div>
                    @endforelse
                </div>
                <div class="mt-10">{{ $hotels->links() }}</div>
            </section>
        </div>
    </div>
@endsection
