@extends('layouts.app')

@section('title', $guide->name . ' — ' . content('site.name', 'Abhiyan'))

@section('content')
    <div x-data="{ lightbox: null }" class="bg-brand-offwhite min-h-screen">
        <!-- Editorial Profile Banner -->
        <section class="relative bg-brand-dark text-white overflow-hidden">
            @if ($guide->portfolio_images && count($guide->portfolio_images) > 0)
                <img src="{{ media_url($guide->portfolio_images[0]) }}" class="absolute inset-0 w-full h-full object-cover opacity-40" alt="">
            @endif
            <div class="absolute inset-0 ab-scrim-hero"></div>
            <div class="relative z-10 max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 pt-20 pb-12">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-ivory/80 mb-6">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span>/</span>
                    <a href="{{ route('guides.index') }}" class="hover:text-white">Guides</a>
                    <span>/</span>
                    <span class="text-brand-ivory font-medium">{{ $guide->name }}</span>
                </nav>
                <div class="flex flex-col sm:flex-row sm:items-end gap-6">
                    <img src="{{ $guide->profile_image_url }}" alt="{{ $guide->name }}"
                        class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl object-cover border-4 border-brand-ivory shadow-2xl shrink-0">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="bg-brand-secondary text-white text-xs font-bold px-3 py-1 rounded-full">Licensed Guide</span>
                            @if ($guide->average_rating > 0)
                                <span class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full tabular-nums">★ {{ number_format($guide->average_rating, 1) }} ({{ $guide->total_reviews }} reviews)</span>
                            @endif
                        </div>
                        <h1 class="font-serif text-4xl sm:text-5xl font-semibold ab-text-shadow">{{ $guide->name }}</h1>
                        <p class="text-brand-accent-light font-semibold text-sm mt-1 uppercase tracking-wider">{{ $guide->specializations_list }}</p>
                    </div>
                </div>
            </div>
        </section>

        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <div class="lg:col-span-8 space-y-8">
                    <!-- Quick Facts -->
                    <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 grid grid-cols-2 sm:grid-cols-4 gap-5">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Experience</p>
                            <p class="font-serif text-xl text-brand-primary font-semibold mt-1 tabular-nums">{{ $guide->years_experience }} Years</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Languages</p>
                            <p class="font-semibold text-sm text-brand-primary mt-1.5">{{ $guide->languages_list }}</p>
                        </div>
                        <div class="col-span-2">
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Direct Contact</p>
                            <p class="text-sm text-brand-primary font-medium mt-1.5 break-all">{{ $guide->email ?? 'Available via Abhiyan' }}@if($guide->phone) • {{ $guide->phone }}@endif</p>
                        </div>
                    </div>

                    <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-4">About {{ $guide->name }}</h2>
                        <p class="text-brand-dark/90 leading-relaxed whitespace-pre-line text-[15px] max-w-[72ch]">{{ $guide->bio }}</p>

                        @if (is_array($guide->certifications) && count($guide->certifications))
                            <div class="mt-6 pt-6 border-t border-brand-primary/10">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-3">Certifications</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($guide->certifications as $cert)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 border border-brand-secondary/25 text-brand-secondary-dark rounded-full text-xs font-semibold">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            {{ $cert }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>

                    @if (is_array($guide->portfolio_images) && count($guide->portfolio_images))
                        <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                            <h2 class="font-serif text-2xl text-brand-primary mb-4">Trail Portfolio</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach ($guide->portfolio_images as $image)
                                    @php $pUrl = media_url($image); @endphp
                                    <button type="button" @click="lightbox = @js($pUrl)" class="overflow-hidden rounded-xl border border-brand-primary/15 group">
                                        <img src="{{ $pUrl }}" class="w-full h-36 object-cover group-hover:scale-105 transition duration-500" alt="{{ $guide->name }} portfolio" loading="lazy">
                                    </button>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <!-- Sticky Hire Sidebar -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24">
                    <div class="bg-white rounded-2xl border-2 border-brand-primary/20 shadow-xl p-6 space-y-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Daily Rate</p>
                            <div class="flex items-baseline gap-1.5 tabular-nums">
                                <span class="font-serif text-4xl font-bold text-brand-primary">${{ number_format($guide->daily_rate) }}</span>
                                <span class="text-sm text-brand-muted">/ day</span>
                            </div>
                            @if ($guide->hourly_rate)
                                <p class="text-xs text-brand-muted mt-1 tabular-nums">Hourly option: ${{ number_format($guide->hourly_rate) }}/hour</p>
                            @endif
                        </div>

                        <div class="space-y-2.5 pt-4 border-t border-brand-primary/10">
                            <button type="button" onclick="window.addToCart('guide', {{ $guide->id }}, this)"
                                class="w-full ab-btn-primary !rounded-xl !py-3.5 text-base">
                                Add to Cart — Hire Now
                            </button>
                            <a href="{{ route('contact.index') }}" class="w-full ab-btn-outline !rounded-xl !py-3">
                                Plan a Custom Route
                            </a>
                        </div>

                        <ul class="pt-4 border-t border-brand-primary/10 space-y-2 text-xs text-brand-muted">
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Licensed &amp; verified professional</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Flexible trip dates &amp; routes</li>
                            <li class="flex items-center gap-2"><svg class="w-4 h-4 text-brand-secondary" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>Free cancellation up to 7 days prior</li>
                        </ul>
                    </div>
                </aside>
            </div>

            @if ($relatedGuides->count())
                <section class="mt-16" x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Similar Guides</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous guide" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next guide" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-3">
                        @foreach ($relatedGuides as $related)
                            <a href="{{ route('guides.show', $related->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[82vw] sm:w-[290px] overflow-hidden flex flex-col snap-start !rounded-2xl group">
                                <div class="h-44 overflow-hidden bg-brand-primary">
                                    <img src="{{ $related->profile_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $related->name }}" loading="lazy">
                                </div>
                                <div class="p-4 flex items-center justify-between gap-2">
                                    <div class="min-w-0">
                                        <h3 class="font-serif text-lg text-brand-primary truncate">{{ $related->name }}</h3>
                                        <p class="text-xs text-brand-accent truncate">{{ $related->specializations_list }}</p>
                                    </div>
                                    <span class="font-bold text-sm text-brand-primary tabular-nums shrink-0">${{ number_format($related->daily_rate) }}/d</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div x-show="lightbox" x-cloak @click="lightbox = null" @keydown.escape.window="lightbox = null"
            class="fixed inset-0 z-[110] bg-brand-dark/90 flex items-center justify-center p-4">
            <img :src="lightbox" alt="Portfolio preview" class="max-h-[90vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain" @click.stop>
            <button type="button" @click="lightbox = null" aria-label="Close preview"
                class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl leading-none flex items-center justify-center">&times;</button>
        </div>
    </div>
@endsection
