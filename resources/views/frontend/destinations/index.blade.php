@extends('layouts.app')

@section('title', content('destinations.index.title', 'Destinations') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('destinations.index.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">{{ content('destinations.index.subtitle') }}</p>
                </div>
                <div class="text-sm font-semibold text-brand-primary bg-white/80 border border-brand-primary/15 px-4 py-2 rounded-full tabular-nums">
                    {{ $destinations->count() }} {{ Str::plural('destination', $destinations->count()) }}
                </div>
            </div>

            <!-- Search & Region Filter -->
            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 mt-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-6">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search Destinations</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Pokhara, Everest, Bhutan..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Region Type</label>
                        <select name="classification" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm capitalize">
                            <option value="">All Regions</option>
                            @foreach (($classifications ?? collect()) as $cls)
                                <option value="{{ $cls }}" @selected(request('classification') === $cls)>{{ ucfirst($cls) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-3 flex gap-2">
                        <button type="submit" class="flex-1 ab-btn-primary !rounded-xl !py-2.5">Search</button>
                        <a href="{{ route('destinations.index') }}" class="ab-btn-outline !rounded-xl !py-2.5 !px-4">Reset</a>
                    </div>
                </form>

                @if (isset($classifications) && $classifications->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-brand-primary/10">
                        <a href="{{ route('destinations.index', request()->except('classification')) }}"
                            class="px-3.5 py-1.5 rounded-full text-xs font-semibold transition {{ !request('classification') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite text-brand-primary border border-brand-primary/15 hover:bg-brand-beige' }}">
                            All
                        </a>
                        @foreach ($classifications as $cls)
                            <a href="{{ route('destinations.index', array_merge(request()->all(), ['classification' => $cls])) }}"
                                class="px-3.5 py-1.5 rounded-full text-xs font-semibold capitalize transition {{ request('classification') === $cls ? 'bg-brand-primary text-white' : 'bg-brand-offwhite text-brand-primary border border-brand-primary/15 hover:bg-brand-beige' }}">
                                {{ $cls }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

            @if ($featured->isNotEmpty() && !request()->hasAny(['q', 'classification']))
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Featured Destinations</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous destination" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next destination" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featured as $destination)
                            <a href="{{ route('destinations.show', $destination->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-[330px] lg:w-[370px] h-60 relative overflow-hidden group snap-start block">
                                <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom flex flex-col justify-end p-5">
                                    @if ($destination->classification)
                                        <span class="text-[11px] uppercase tracking-wider text-brand-accent-light font-semibold mb-1">{{ $destination->classification }}</span>
                                    @endif
                                    <span class="font-serif text-2xl sm:text-3xl text-white font-semibold ab-text-shadow">{{ $destination->name }}</span>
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

            <section class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($destinations as $destination)
                    <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                        <a href="{{ route('destinations.show', $destination->slug) }}" class="block h-56 overflow-hidden relative">
                            <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-dark/45 via-transparent to-transparent"></div>
                            @if ($destination->classification)
                                <span class="absolute top-4 left-4 text-[11px] font-bold px-3 py-1 rounded-full bg-white/95 text-brand-primary capitalize shadow-sm">
                                    {{ $destination->classification }}
                                </span>
                            @endif
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <h2 class="font-serif text-2xl font-semibold text-brand-primary">
                                        <a href="{{ route('destinations.show', $destination->slug) }}" class="hover:text-brand-accent transition">{{ $destination->name }}</a>
                                    </h2>
                                    @if ($destination->children->isNotEmpty())
                                        <span class="text-[11px] font-semibold text-brand-muted shrink-0 tabular-nums">{{ $destination->children->count() }} places</span>
                                    @endif
                                </div>
                                @if ($destination->short_description)
                                    <p class="text-sm text-brand-muted mt-2.5 leading-relaxed">{{ Str::limit($destination->short_description, 120) }}</p>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-brand-primary/10 space-y-3">
                                @if ($destination->children->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach ($destination->children->take(4) as $child)
                                            <a href="{{ route('destinations.show', $child->slug) }}"
                                                class="text-xs bg-brand-offwhite border border-brand-primary/15 hover:bg-brand-beige hover:border-brand-accent/40 text-brand-primary px-2.5 py-1 rounded-full transition">
                                                {{ $child->name }}
                                            </a>
                                        @endforeach
                                    </div>
                                @endif
                                <a href="{{ route('destinations.show', $destination->slug) }}" class="inline-flex items-center text-sm font-semibold text-brand-accent hover:text-brand-primary transition">
                                    Explore {{ $destination->name }} →
                                </a>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                        <p class="font-serif text-2xl text-brand-primary">No destinations found</p>
                        <a href="{{ route('destinations.index') }}" class="ab-btn-outline !py-2 text-xs">Show All Destinations</a>
                    </div>
                @endforelse
            </section>
        </div>
    </div>
@endsection
