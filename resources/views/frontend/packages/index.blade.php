@extends('layouts.app')

@section('title', content('packages.title', 'Travel Packages') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $hasFilters = request()->hasAny(['q', 'destination', 'category', 'difficulty', 'duration', 'min_price', 'max_price', 'classification', 'travelers']);
        $activeFilterLabels = array_filter([
            request('q') ? 'Search: ' . request('q') : null,
            request('destination') ? 'Destination: ' . request('destination') : null,
            request('category') ? 'Category: ' . request('category') : null,
            request('difficulty') ? 'Difficulty: ' . ucfirst(request('difficulty')) : null,
            request('duration') ? 'Up to ' . request('duration') . ' days' : null,
            request('min_price') ? 'Min $' . request('min_price') : null,
            request('max_price') ? 'Max $' . request('max_price') : null,
        ]);
    @endphp

    <!-- Header & Advanced Filter Bar -->
    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('packages.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">
                        Curated Himalayan treks, heritage routes, and international escapes — filter by region, pace, duration, or budget.
                    </p>
                </div>
                <div class="text-sm font-semibold text-brand-primary bg-white/80 border border-brand-primary/15 px-4 py-2 rounded-full tabular-nums">
                    {{ $packages->total() }} {{ Str::plural('package', $packages->total()) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 sm:p-6 mt-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-4">
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Everest, Mustang, safari..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Destination</label>
                        <select name="destination" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Destinations</option>
                            @foreach ($destinationOptions as $dest)
                                <option value="{{ $dest['slug'] }}" @selected(request('destination') == $dest['slug'])>
                                    {{ str_repeat('— ', $dest['depth']) }}{{ $dest['name'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Category</label>
                        <select name="category" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category }}" @selected(request('category') == $category)>{{ $category }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Difficulty</label>
                        <select name="difficulty" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm capitalize">
                            <option value="">Any Level</option>
                            @foreach (['easy', 'moderate', 'difficult', 'expert'] as $level)
                                <option value="{{ $level }}" @selected(request('difficulty') == $level)>{{ ucfirst($level) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Max Days</label>
                        <select name="duration" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">Any Length</option>
                            @foreach ([3 => 'Up to 3 days', 7 => 'Up to 7 days', 14 => 'Up to 14 days', 21 => 'Up to 21 days', 30 => 'Up to 30 days'] as $val => $lbl)
                                <option value="{{ $val }}" @selected((string) request('duration') === (string) $val)>{{ $lbl }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Min Price</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0"
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm tabular-nums">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Max Price</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="5000"
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm tabular-nums">
                    </div>
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Newest First</option>
                            <option value="price_asc" @selected(request('sort') === 'price_asc')>Price: Low to High</option>
                            <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High to Low</option>
                            <option value="duration_asc" @selected(request('sort') === 'duration_asc')>Shortest Duration</option>
                        </select>
                    </div>
                    <div class="lg:col-span-2 flex items-end gap-2">
                        <button type="submit" class="flex-1 ab-btn-primary !rounded-xl !py-2.5">Apply Filters</button>
                        <a href="{{ route('packages.index') }}" class="ab-btn-outline !rounded-xl !py-2.5 !px-4">Reset</a>
                    </div>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="flex flex-wrap items-center gap-2 mt-4 pt-4 border-t border-brand-primary/10">
                        <a href="{{ route('packages.index', request()->except('category', 'page')) }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ !request('category') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite text-brand-primary border border-brand-primary/15 hover:bg-brand-beige' }}">
                            All
                        </a>
                        @foreach ($categories as $cat)
                            <a href="{{ route('packages.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                                class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ request('category') === $cat ? 'bg-brand-primary text-white' : 'bg-brand-offwhite text-brand-primary border border-brand-primary/15 hover:bg-brand-beige' }}">
                                {{ $cat }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (!empty($activeFilterLabels))
                <div class="flex flex-wrap items-center gap-2 mt-4 text-xs">
                    <span class="font-semibold text-brand-muted">Active:</span>
                    @foreach ($activeFilterLabels as $lbl)
                        <span class="px-3 py-1 rounded-full bg-brand-primary/10 text-brand-primary font-medium">{{ $lbl }}</span>
                    @endforeach
                    <a href="{{ route('packages.index') }}" class="text-brand-accent font-semibold hover:underline ml-1">Clear all</a>
                </div>
            @endif
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">

            @if (isset($featuredPackages) && $featuredPackages->count() >= 2 && !$hasFilters)
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Featured Departures</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous featured package" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next featured package" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featuredPackages as $feat)
                            <a href="{{ route('packages.show', $feat->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[86vw] sm:w-[360px] lg:w-[410px] h-72 relative overflow-hidden group snap-start block">
                                <img src="{{ $feat->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $feat->name }}" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom"></div>
                                <div class="absolute top-4 left-4 flex items-center gap-2">
                                    <span class="bg-brand-secondary text-white text-[11px] font-bold px-3 py-1 rounded-full tabular-nums">{{ $feat->duration_days }} Days</span>
                                    @if ($feat->difficulty_level)
                                        <span class="bg-white/90 text-brand-primary text-[11px] font-bold px-2.5 py-1 rounded-full capitalize">{{ $feat->difficulty_level }}</span>
                                    @endif
                                </div>
                                <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                                    <h3 class="font-serif text-2xl ab-text-shadow leading-snug">{{ $feat->name }}</h3>
                                    <div class="flex items-center justify-between mt-2 text-sm">
                                        <span class="text-brand-ivory/90 truncate pr-2">{{ $feat->destination }}</span>
                                        @if ($feat->is_price_on_request)
                                            <span class="font-semibold text-brand-accent-light shrink-0">On request</span>
                                        @else
                                            <span class="font-bold text-brand-ivory tabular-nums shrink-0">{{ $feat->currency }} {{ number_format($feat->final_price) }}</span>
                                        @endif
                                    </div>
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

            <!-- Packages Grid -->
            <section>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse ($packages as $package)
                        @php($destNames = $package->destinations->pluck('name'))
                        <article class="ab-carousel-card-light overflow-hidden flex flex-col group !rounded-2xl">
                            <a href="{{ route('packages.show', $package->slug) }}" class="relative h-56 overflow-hidden block">
                                <img src="{{ $package->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                                    alt="{{ $package->name }}" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/55 via-transparent to-transparent"></div>
                                <div class="absolute top-4 left-4 flex items-center gap-2">
                                    <span class="bg-white/95 text-brand-primary text-[11px] font-bold px-3 py-1 rounded-full shadow-sm tabular-nums">
                                        {{ $package->duration_days }}D / {{ $package->duration_nights }}N
                                    </span>
                                    @if ($package->difficulty_level)
                                        <span class="bg-brand-dark/75 text-brand-ivory text-[11px] font-semibold px-2.5 py-1 rounded-full capitalize">
                                            {{ $package->difficulty_level }}
                                        </span>
                                    @endif
                                </div>
                                @if ($package->discount_price && !$package->is_price_on_request && $package->price > $package->discount_price)
                                    <span class="absolute top-4 right-4 bg-brand-secondary text-white text-[11px] font-bold px-2.5 py-1 rounded-full tabular-nums">
                                        Save {{ round((($package->price - $package->discount_price) / $package->price) * 100) }}%
                                    </span>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                                <div>
                                    <p class="text-xs font-semibold text-brand-accent uppercase tracking-wider mb-1.5 truncate">
                                        {{ $destNames->isNotEmpty() ? $destNames->implode(', ') : $package->destination }}
                                    </p>
                                    <h2 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition leading-snug mb-2">
                                        <a href="{{ route('packages.show', $package->slug) }}">{{ $package->name }}</a>
                                    </h2>
                                    <p class="text-brand-muted text-sm leading-relaxed line-clamp-2">{{ $package->short_description }}</p>
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex justify-between items-center gap-3">
                                    <div class="tabular-nums">
                                        @if ($package->is_price_on_request)
                                            <span class="text-base font-bold text-brand-primary">Price on request</span>
                                        @elseif ($package->discount_price)
                                            <span class="block text-brand-muted line-through text-xs">{{ $package->currency }} {{ number_format($package->price) }}</span>
                                            <span class="text-2xl font-bold text-brand-primary">{{ $package->currency }} {{ number_format($package->discount_price) }}</span>
                                        @else
                                            <span class="block text-[11px] uppercase tracking-wider text-brand-muted">From</span>
                                            <span class="text-2xl font-bold text-brand-primary">{{ $package->currency }} {{ number_format($package->price) }}</span>
                                        @endif
                                    </div>
                                    <a href="{{ route('packages.show', $package->slug) }}" class="ab-btn-primary !py-2 !px-5 text-xs">View Trip</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                            <p class="font-serif text-2xl text-brand-primary">No matching packages</p>
                            <p class="text-sm text-brand-muted">Try adjusting your filters or clearing the search term.</p>
                            <a href="{{ route('packages.index') }}" class="ab-btn-outline !py-2 text-xs mt-2">View All Packages</a>
                        </div>
                    @endforelse
                </div>

                <div class="mt-10">{{ $packages->links() }}</div>
            </section>
        </div>
    </div>
@endsection
