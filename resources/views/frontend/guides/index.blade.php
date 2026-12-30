@extends('layouts.app')

@section('title', content('guides.title', 'Local Guides & Experts') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $hasFilters = request()->hasAny(['q', 'language', 'specialization']);
    @endphp

    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('guides.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">
                        Licensed Himalayan trek leaders, cultural storytellers, and wildlife experts ready to guide your journey safely.
                    </p>
                </div>
                <div class="text-sm font-semibold text-brand-primary bg-white/80 border border-brand-primary/15 px-4 py-2 rounded-full tabular-nums">
                    {{ $guides->total() }} {{ Str::plural('guide', $guides->total()) }}
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 sm:p-6 mt-8">
                <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search Guides</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Name or bio keyword..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Language</label>
                        <select name="language" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Languages</option>
                            @foreach ($languages as $lang)
                                <option value="{{ $lang }}" @selected(request('language') === $lang)>{{ $lang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Specialization</label>
                        <select name="specialization" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Specializations</option>
                            @foreach ($specializations as $spec)
                                <option value="{{ $spec }}" @selected(request('specialization') === $spec)>{{ $spec }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Featured</option>
                            <option value="experience_desc" @selected(request('sort') === 'experience_desc')>Most Experienced</option>
                            <option value="rate_asc" @selected(request('sort') === 'rate_asc')>Rate: Low to High</option>
                            <option value="rate_desc" @selected(request('sort') === 'rate_desc')>Rate: High to Low</option>
                        </select>
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="flex-1 ab-btn-primary !rounded-xl !py-2.5">Filter</button>
                        <a href="{{ route('guides.index') }}" class="ab-btn-outline !rounded-xl !py-2.5 !px-4">Reset</a>
                    </div>
                </form>

                <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-brand-primary/10">
                    <a href="{{ route('guides.index', request()->except('specialization', 'page')) }}"
                        class="px-3 py-1 rounded-full text-xs font-semibold transition {{ !request('specialization') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">All</a>
                    @foreach (array_slice($specializations, 0, 6) as $spec)
                        <a href="{{ route('guides.index', array_merge(request()->except('page'), ['specialization' => $spec])) }}"
                            class="px-3 py-1 rounded-full text-xs font-semibold transition {{ request('specialization') === $spec ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">{{ $spec }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-16">
            @if (isset($featuredGuides) && $featuredGuides->count() >= 2 && !$hasFilters)
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Top-Rated Local Experts</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous guide" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next guide" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featuredGuides as $feat)
                            <a href="{{ route('guides.show', $feat->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[82vw] sm:w-[300px] h-80 relative overflow-hidden group snap-start block">
                                <img src="{{ $feat->profile_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $feat->name }}" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom"></div>
                                @if ($feat->average_rating > 0)
                                    <span class="absolute top-4 right-4 bg-white/95 text-brand-primary text-xs font-bold px-2.5 py-1 rounded-full tabular-nums">★ {{ number_format($feat->average_rating, 1) }}</span>
                                @endif
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <p class="text-[11px] uppercase tracking-wider text-brand-accent-light font-semibold truncate">{{ $feat->specializations_list }}</p>
                                    <h3 class="font-serif text-2xl ab-text-shadow">{{ $feat->name }}</h3>
                                    <p class="text-xs text-brand-ivory/90 mt-1 tabular-nums">{{ $feat->years_experience }} yrs exp • ${{ number_format($feat->daily_rate) }}/day</p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <section>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse ($guides as $guide)
                        <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                            <a href="{{ route('guides.show', $guide->slug) }}" class="relative h-64 overflow-hidden block bg-brand-primary">
                                <img src="{{ $guide->profile_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $guide->name }}" loading="lazy">
                                <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/60 via-transparent to-transparent"></div>
                                @if ($guide->is_featured)
                                    <span class="absolute top-4 left-4 bg-brand-secondary text-white text-[11px] font-bold px-3 py-1 rounded-full">Featured</span>
                                @endif
                                @if ($guide->average_rating > 0)
                                    <span class="absolute top-4 right-4 bg-white/95 text-brand-primary text-xs font-bold px-2.5 py-1 rounded-full tabular-nums">
                                        ★ {{ number_format($guide->average_rating, 1) }}
                                    </span>
                                @endif
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <div class="flex justify-between items-start gap-2 mb-2">
                                        <h2 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition">
                                            <a href="{{ route('guides.show', $guide->slug) }}">{{ $guide->name }}</a>
                                        </h2>
                                        <span class="text-xs font-semibold text-brand-muted shrink-0 tabular-nums">{{ $guide->years_experience }} yrs</span>
                                    </div>
                                    <p class="text-xs font-semibold text-brand-accent uppercase tracking-wider mb-2">{{ $guide->specializations_list }}</p>
                                    <p class="text-xs text-brand-muted mb-3">Languages: <span class="text-brand-dark font-medium">{{ $guide->languages_list }}</span></p>
                                    <p class="text-sm text-brand-muted line-clamp-2">{{ $guide->bio }}</p>
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex items-center justify-between gap-3">
                                    <div class="tabular-nums">
                                        <span class="text-2xl font-bold text-brand-primary">${{ number_format($guide->daily_rate) }}</span>
                                        <span class="text-xs text-brand-muted">/ day</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('guides.show', $guide->slug) }}" class="ab-btn-outline !py-2 !px-3.5 text-xs">Profile</a>
                                        <button type="button" onclick="window.addToCart('guide', {{ $guide->id }}, this)" class="ab-btn-primary !py-2 !px-4 text-xs">Hire</button>
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                            <p class="font-serif text-2xl text-brand-primary">No guides found</p>
                            <a href="{{ route('guides.index') }}" class="ab-btn-outline !py-2 text-xs">Show All Guides</a>
                        </div>
                    @endforelse
                </div>
                <div class="mt-10">{{ $guides->links() }}</div>
            </section>
        </div>
    </div>
@endsection
