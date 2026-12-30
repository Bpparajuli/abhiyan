@extends('layouts.app')

@section('title', content('rentals.title', 'Rentals') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $hasFilters = request()->hasAny(['q', 'type', 'location', 'max_price']);
    @endphp

    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('rentals.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">
                        Reliable vehicles, motorbikes, and alpine trekking gear — sanitized, inspected, and ready for pickup or hotel delivery.
                    </p>
                </div>
                <div class="text-sm font-semibold text-brand-primary bg-white/80 border border-brand-primary/15 px-4 py-2 rounded-full tabular-nums">
                    {{ $rentals->total() }} {{ Str::plural('item', $rentals->total()) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 sm:p-6 mt-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="SUV, jacket, bike..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Type</label>
                        <select name="type" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm capitalize">
                            <option value="">All Types</option>
                            @foreach ($types as $type)
                                <option value="{{ $type }}" @selected(request('type') === $type)>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Location</label>
                        <select name="location" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Locations</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc }}" @selected(request('location') === $loc)>{{ $loc }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Max / Day</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="e.g. 100"
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm tabular-nums">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                        </select>
                    </div>
                    <div class="sm:col-span-2 lg:col-span-5 flex flex-wrap items-center justify-between gap-3 pt-2 border-t border-brand-primary/10">
                        <div class="flex flex-wrap gap-2">
                            <a href="{{ route('rentals.index', request()->except('type', 'page')) }}"
                                class="px-3.5 py-1 rounded-full text-xs font-semibold transition {{ !request('type') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">All</a>
                            @foreach ($types as $t)
                                <a href="{{ route('rentals.index', array_merge(request()->except('page'), ['type' => $t])) }}"
                                    class="px-3.5 py-1 rounded-full text-xs font-semibold capitalize transition {{ request('type') === $t ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">{{ $t }}</a>
                            @endforeach
                        </div>
                        <div class="flex gap-2">
                            <button type="submit" class="ab-btn-primary !rounded-xl !py-2 !px-5 text-xs">Apply Filters</button>
                            <a href="{{ route('rentals.index') }}" class="ab-btn-outline !rounded-xl !py-2 !px-4 text-xs">Reset</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @if (isset($featuredRentals) && $featuredRentals->count() >= 2 && !$hasFilters)
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Popular Rentals</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous rental" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next rental" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featuredRentals as $feat)
                            @php $img = ($feat->images && count($feat->images) > 0) ? media_url($feat->images[0]) : asset('images/placeholder.jpg'); @endphp
                            <a href="{{ route('rentals.show', $feat->id) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-[340px] h-64 relative overflow-hidden group snap-start block">
                                <img src="{{ $img }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $feat->display_name }}" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom"></div>
                                <span class="absolute top-4 left-4 bg-white/95 text-brand-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full capitalize">{{ $feat->type }}</span>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <h3 class="font-serif text-2xl ab-text-shadow">{{ $feat->display_name }}</h3>
                                    <div class="flex items-center justify-between text-sm mt-1">
                                        <span class="text-brand-ivory/85">{{ $feat->location }}</span>
                                        <span class="font-bold tabular-nums">${{ number_format($feat->price_per_day) }}/day</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <section>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse ($rentals as $rental)
                        @php $rentalImg = ($rental->images && count($rental->images) > 0) ? media_url($rental->images[0]) : asset('images/placeholder.jpg'); @endphp
                        <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                            <a href="{{ route('rentals.show', $rental->id) }}" class="relative h-52 overflow-hidden block bg-brand-beige">
                                <img src="{{ $rentalImg }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $rental->display_name }}" loading="lazy">
                                <span class="absolute top-4 left-4 px-2.5 py-1 text-[11px] font-bold rounded-full bg-white/95 text-brand-primary capitalize shadow-sm">{{ $rental->type }}</span>
                                @if ($rental->price_per_week && $rental->price_per_day * 7 > $rental->price_per_week)
                                    <span class="absolute top-4 right-4 px-2.5 py-1 text-[11px] font-bold rounded-full bg-brand-secondary text-white tabular-nums">
                                        Save ${{ number_format($rental->price_per_day * 7 - $rental->price_per_week) }}/wk
                                    </span>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                                <div>
                                    <p class="text-xs font-semibold text-brand-accent uppercase tracking-wider mb-1">{{ $rental->location }}</p>
                                    <h2 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition">
                                        <a href="{{ route('rentals.show', $rental->id) }}">{{ $rental->display_name }}</a>
                                    </h2>
                                    @if ($rental->brand || $rental->model)
                                        <p class="text-xs text-brand-muted mt-1">{{ trim($rental->brand . ' ' . $rental->model . ($rental->year ? ' • ' . $rental->year : '')) }}</p>
                                    @endif
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex justify-between items-center gap-3">
                                    <div class="tabular-nums">
                                        <span class="text-2xl font-bold text-brand-primary">${{ number_format($rental->price_per_day) }}</span>
                                        <span class="text-brand-muted text-xs">/ day</span>
                                    </div>
                                    <a href="{{ route('rentals.show', $rental->id) }}" class="ab-btn-primary !py-2 !px-5 text-xs">View Details</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                            <p class="font-serif text-2xl text-brand-primary">No rentals found</p>
                            <a href="{{ route('rentals.index') }}" class="ab-btn-outline !py-2 text-xs">Reset Filters</a>
                        </div>
                    @endforelse
                </div>
                <div class="mt-10">{{ $rentals->links() }}</div>
            </section>
        </div>
    </div>
@endsection
