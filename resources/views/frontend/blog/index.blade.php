@extends('layouts.app')

@section('title', content('blog.title', 'Travel Blog') . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $hasFilters = request()->hasAny(['search', 'category']);
    @endphp

    <section class="bg-brand-beige border-b border-brand-primary/15 py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h1 class="font-serif text-4xl sm:text-5xl font-semibold text-brand-primary tracking-tight">{{ content('blog.title') }}</h1>
                    <p class="text-brand-muted mt-3 max-w-2xl text-base sm:text-lg">
                        Route guides, seasonal packing notes, cultural stories, and field dispatches from across the Himalayas.
                    </p>
                </div>
                <a href="{{ route('blog.rss') }}" class="ab-btn-outline !py-2 !px-4 text-xs">RSS Feed</a>
            </div>

            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 mt-8">
                <form method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                    <div class="md:col-span-5">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Search Articles</label>
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search stories, treks, tips..."
                            class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Category</label>
                        <select name="category" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="">All Categories</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1.5">Sort By</label>
                        <select name="sort" class="w-full rounded-xl border-brand-primary/20 bg-brand-offwhite text-brand-primary text-sm">
                            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Latest</option>
                            <option value="popular" @selected(request('sort') === 'popular')>Most Read</option>
                            <option value="oldest" @selected(request('sort') === 'oldest')>Oldest</option>
                        </select>
                    </div>
                    <div class="md:col-span-2 flex gap-2">
                        <button type="submit" class="flex-1 ab-btn-primary !rounded-xl !py-2.5">Search</button>
                        <a href="{{ route('blog.index') }}" class="ab-btn-outline !rounded-xl !py-2.5 !px-3.5">Reset</a>
                    </div>
                </form>

                @if ($categories->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mt-4 pt-4 border-t border-brand-primary/10">
                        <a href="{{ route('blog.index', request()->except('category', 'page')) }}"
                            class="px-3.5 py-1 rounded-full text-xs font-semibold transition {{ !request('category') ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">All</a>
                        @foreach ($categories as $cat)
                            <a href="{{ route('blog.index', array_merge(request()->except('page'), ['category' => $cat])) }}"
                                class="px-3.5 py-1 rounded-full text-xs font-semibold transition {{ request('category') === $cat ? 'bg-brand-primary text-white' : 'bg-brand-offwhite border border-brand-primary/15 text-brand-primary hover:bg-brand-beige' }}">{{ $cat }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    <div class="bg-brand-offwhite min-h-screen py-12 sm:py-16">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 space-y-14">

            @if (isset($featuredPosts) && $featuredPosts->count() >= 2 && !$hasFilters)
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Popular Stories</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous article" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next article" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($featuredPosts as $feat)
                            <a href="{{ route('blog.show', $feat->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[86vw] sm:w-[390px] h-72 relative overflow-hidden group snap-start block">
                                <img src="{{ $feat->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700" alt="{{ $feat->title }}" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom"></div>
                                <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                                    <p class="text-[11px] uppercase tracking-wider text-brand-accent-light font-semibold mb-1.5">
                                        {{ $feat->category ?? 'Travel' }}@if($feat->published_at) • {{ $feat->published_at->format('M d, Y') }}@endif
                                    </p>
                                    <h3 class="font-serif text-2xl ab-text-shadow leading-snug line-clamp-2">{{ $feat->title }}</h3>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-7">
                        @forelse ($posts as $post)
                            <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                                <a href="{{ route('blog.show', $post->slug) }}" class="block h-52 overflow-hidden relative">
                                    <img src="{{ $post->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $post->title }}" loading="lazy">
                                    <span class="absolute top-3 left-3 bg-white/95 text-brand-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full">{{ $post->category ?? 'Travel' }}</span>
                                </a>
                                <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                    <div>
                                        <p class="text-xs text-brand-muted mb-2 tabular-nums">
                                            @if ($post->published_at){{ $post->published_at->format('M d, Y') }} • @endif{{ number_format($post->views) }} views
                                        </p>
                                        <h2 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition leading-snug mb-2">
                                            <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                        </h2>
                                        <p class="text-sm text-brand-muted line-clamp-3 leading-relaxed">{{ $post->excerpt }}</p>
                                    </div>
                                    <a href="{{ route('blog.show', $post->slug) }}" class="text-sm font-semibold text-brand-accent hover:text-brand-primary transition">Read Article →</a>
                                </div>
                            </article>
                        @empty
                            <div class="col-span-full text-center py-16 bg-white rounded-2xl border border-brand-primary/15 space-y-3">
                                <p class="font-serif text-2xl text-brand-primary">No articles found</p>
                                <a href="{{ route('blog.index') }}" class="ab-btn-outline !py-2 text-xs">Show All Posts</a>
                            </div>
                        @endforelse
                    </div>
                    <div class="mt-10">{{ $posts->links() }}</div>
                </div>

                <aside class="lg:col-span-4 space-y-6 lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6">
                        <h3 class="font-serif text-xl text-brand-primary mb-4">Recent Dispatches</h3>
                        <ul class="divide-y divide-brand-primary/10">
                            @foreach ($recentPosts as $recent)
                                <li class="py-3 first:pt-0 last:pb-0">
                                    <a href="{{ route('blog.show', $recent->slug) }}" class="flex gap-3 group">
                                        <img src="{{ $recent->featured_image_url }}" alt="{{ $recent->title }}" class="w-16 h-16 rounded-xl object-cover shrink-0">
                                        <div class="min-w-0">
                                            <p class="font-serif text-sm font-semibold text-brand-primary group-hover:text-brand-accent transition line-clamp-2 leading-snug">{{ $recent->title }}</p>
                                            <p class="text-[11px] text-brand-muted mt-1">{{ $recent->published_at?->diffForHumans() }}</p>
                                        </div>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-brand-primary text-brand-ivory rounded-2xl p-6 space-y-3">
                        <h3 class="font-serif text-2xl text-white">Plan Your Route</h3>
                        <p class="text-sm text-brand-ivory/85 leading-relaxed">Estimate permits, stays, guides, and daily costs before booking.</p>
                        <a href="{{ route('calculator.index') }}" class="ab-btn-light !py-2.5 text-xs">Open Cost Calculator</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
@endsection
