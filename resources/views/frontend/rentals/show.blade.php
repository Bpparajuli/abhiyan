@extends('layouts.app')

@section('title', $rental->display_name . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    @php
        $gallery = collect($rental->images ?? [])->filter()->map(fn ($p) => media_url($p))->values();
        if ($gallery->isEmpty()) {
            $gallery = collect([asset('images/placeholder.jpg')]);
        }
    @endphp

    <div x-data="{ activeImg: @js($gallery->first()), lightbox: null }" class="bg-brand-offwhite min-h-screen py-10 sm:py-12">
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8">
            <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-muted mb-6">
                <a href="{{ route('home') }}" class="hover:text-brand-accent">Home</a>
                <span>/</span>
                <a href="{{ route('rentals.index') }}" class="hover:text-brand-accent">Rentals</a>
                <span>/</span>
                <span class="text-brand-primary font-medium">{{ $rental->display_name }}</span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Gallery & Specs -->
                <div class="lg:col-span-8 space-y-7">
                    <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm overflow-hidden">
                        <button type="button" @click="lightbox = activeImg" class="block w-full relative bg-brand-beige overflow-hidden">
                            <img :src="activeImg" alt="{{ $rental->display_name }}" class="w-full h-[360px] sm:h-[460px] object-cover">
                            <span class="absolute top-4 left-4 bg-brand-primary text-white text-xs font-bold px-3 py-1 rounded-full capitalize">{{ $rental->type }}</span>
                        </button>
                        @if ($gallery->count() > 1)
                            <div class="flex gap-3 p-4 overflow-x-auto no-scrollbar border-t border-brand-primary/10">
                                @foreach ($gallery as $imgUrl)
                                    <button type="button" @click="activeImg = @js($imgUrl)"
                                        class="w-24 h-16 rounded-xl overflow-hidden border-2 shrink-0 transition"
                                        :class="activeImg === @js($imgUrl) ? 'border-brand-accent' : 'border-transparent opacity-75 hover:opacity-100'">
                                        <img src="{{ $imgUrl }}" alt="{{ $rental->display_name }}" class="w-full h-full object-cover">
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8 space-y-6">
                        <div>
                            <h1 class="font-serif text-3xl sm:text-4xl font-semibold text-brand-primary">{{ $rental->display_name }}</h1>
                            <p class="text-brand-muted mt-1 text-sm">
                                {{ trim(($rental->brand ?? '') . ' ' . ($rental->model ?? '')) }}
                                @if ($rental->year) • {{ $rental->year }} @endif
                            </p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="bg-brand-offwhite border border-brand-primary/10 rounded-xl p-4">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1">Pickup Location</p>
                                <p class="font-semibold text-brand-primary">{{ $rental->location }}</p>
                                @if ($rental->pickup_address)
                                    <p class="text-xs text-brand-muted mt-0.5">{{ $rental->pickup_address }}</p>
                                @endif
                            </div>
                            <div class="bg-brand-offwhite border border-brand-primary/10 rounded-xl p-4">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted mb-1">Category</p>
                                <p class="font-semibold text-brand-primary capitalize">{{ $rental->type }}</p>
                                @if ($rental->security_deposit)
                                    <p class="text-xs text-brand-muted mt-0.5 tabular-nums">Security deposit: ${{ number_format($rental->security_deposit) }}</p>
                                @endif
                            </div>
                        </div>

                        @if (is_array($rental->features) && count($rental->features))
                            <div>
                                <h2 class="font-serif text-2xl text-brand-primary mb-3">Included Features</h2>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                    @foreach ($rental->features as $feature)
                                        <div class="flex items-center gap-2 text-sm text-brand-dark/90 bg-brand-beige/60 px-3.5 py-2.5 rounded-xl">
                                            <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            <span>{{ $feature }}</span>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if ($rental->terms_conditions)
                            <div class="pt-5 border-t border-brand-primary/10">
                                <h2 class="font-serif text-xl text-brand-primary mb-2">Terms &amp; Conditions</h2>
                                <p class="text-sm text-brand-muted whitespace-pre-line leading-relaxed">{{ $rental->terms_conditions }}</p>
                            </div>
                        @endif
                    </section>
                </div>

                <!-- Sticky Booking Sidebar -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl border-2 border-brand-primary/20 shadow-xl p-6 space-y-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Daily Rate</p>
                            <div class="flex items-baseline gap-1.5 tabular-nums">
                                <span class="font-serif text-4xl font-bold text-brand-primary">${{ number_format($rental->price_per_day) }}</span>
                                <span class="text-sm text-brand-muted">/ day</span>
                            </div>
                            @if ($rental->price_per_week)
                                <div class="mt-3 bg-emerald-50 border border-brand-secondary/25 rounded-xl p-3 text-xs text-brand-secondary-dark flex justify-between items-center tabular-nums">
                                    <span>Weekly rate</span>
                                    <span class="font-bold">${{ number_format($rental->price_per_week) }}
                                        @if ($rental->price_per_day * 7 > $rental->price_per_week)
                                            (save ${{ number_format($rental->price_per_day * 7 - $rental->price_per_week) }})
                                        @endif
                                    </span>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-2.5 pt-4 border-t border-brand-primary/10">
                            <button type="button" onclick="window.addToCart('rental', {{ $rental->id }}, this)"
                                class="w-full ab-btn-primary !rounded-xl !py-3.5 text-base">
                                Add to Cart — Rent Now
                            </button>
                            <a href="{{ route('contact.index') }}" class="w-full ab-btn-outline !rounded-xl !py-3">
                                Request Hotel Delivery
                            </a>
                        </div>
                    </div>
                </aside>
            </div>

            @if (isset($relatedRentals) && $relatedRentals->isNotEmpty())
                <section class="mt-16" x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Similar Rentals</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-3">
                        @foreach ($relatedRentals as $rel)
                            @php $relImg = ($rel->images && count($rel->images) > 0) ? media_url($rel->images[0]) : asset('images/placeholder.jpg'); @endphp
                            <article class="ab-carousel-card-light flex-shrink-0 w-[82vw] sm:w-[300px] overflow-hidden flex flex-col snap-start !rounded-2xl group">
                                <a href="{{ route('rentals.show', $rel->id) }}" class="relative h-40 overflow-hidden block">
                                    <img src="{{ $relImg }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $rel->display_name }}" loading="lazy">
                                    <span class="absolute top-3 left-3 bg-white/95 text-brand-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full capitalize">{{ $rel->type }}</span>
                                </a>
                                <div class="p-4 flex items-center justify-between gap-2">
                                    <h3 class="font-serif text-lg text-brand-primary truncate">{{ $rel->display_name }}</h3>
                                    <span class="text-sm font-bold text-brand-primary tabular-nums shrink-0">${{ number_format($rel->price_per_day) }}/d</span>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div x-show="lightbox" x-cloak @click="lightbox = null" @keydown.escape.window="lightbox = null"
            class="fixed inset-0 z-[110] bg-brand-dark/90 flex items-center justify-center p-4">
            <img :src="lightbox" alt="Rental preview" class="max-h-[90vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain" @click.stop>
            <button type="button" @click="lightbox = null" aria-label="Close preview"
                class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl leading-none flex items-center justify-center">&times;</button>
        </div>
    </div>
@endsection
