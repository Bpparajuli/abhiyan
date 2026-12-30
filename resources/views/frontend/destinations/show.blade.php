@extends('layouts.app')

@section('title', $destination->seo_title ?: $destination->name)
@section('meta_description', $destination->seo_description ?: \Illuminate\Support\Str::limit($destination->short_description ?? $destination->name, 155))

@section('content')
    <div x-data="{ lightbox: null }" class="bg-brand-offwhite min-h-screen">
        <!-- Hero Banner -->
        <section class="relative min-h-[400px] sm:min-h-[460px] flex items-end bg-brand-dark overflow-hidden">
            <img src="{{ $destination->featured_image_url }}" alt="{{ $destination->name }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 ab-scrim-hero"></div>
            <div class="relative z-10 max-w-[1380px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 text-white">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-ivory/80 mb-5">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span>/</span>
                    <a href="{{ route('destinations.index') }}" class="hover:text-white">Destinations</a>
                    @if ($parent)
                        <span>/</span>
                        <a href="{{ route('destinations.show', $parent->slug) }}" class="hover:text-white">{{ $parent->name }}</a>
                    @endif
                    <span>/</span>
                    <span class="text-brand-ivory font-medium">{{ $destination->name }}</span>
                </nav>
                @if ($destination->classification)
                    <span class="inline-block bg-brand-accent/85 text-white text-xs font-semibold px-3 py-1 rounded-full capitalize mb-3">{{ $destination->classification }}</span>
                @endif
                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold ab-text-shadow leading-tight">{{ $destination->name }}</h1>
                @if ($destination->short_description)
                    <p class="text-brand-ivory/90 mt-3 text-base sm:text-lg max-w-2xl ab-text-shadow">{{ $destination->short_description }}</p>
                @endif
            </div>
        </section>

        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
            <!-- Description + Gallery -->
            @if ($destination->full_description || count($destination->gallery_image_urls))
                <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8 space-y-6">
                    @if ($destination->full_description)
                        <div>
                            <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-3">About {{ $destination->name }}</h2>
                            <div class="text-brand-dark/90 leading-relaxed whitespace-pre-line text-[15px] max-w-[75ch]">{{ $destination->full_description }}</div>
                        </div>
                    @endif
                    @if (count($destination->gallery_image_urls))
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 pt-4 border-t border-brand-primary/10">
                            @foreach ($destination->gallery_image_urls as $image)
                                <button type="button" @click="lightbox = @js($image)" class="overflow-hidden rounded-xl border border-brand-primary/15 group">
                                    <img src="{{ $image }}" alt="{{ $destination->name }}" class="w-full h-32 object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </section>
            @endif

            <!-- Child Destinations Carousel -->
            @if ($children->isNotEmpty())
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Places in {{ $destination->name }}</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous place" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next place" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($children as $child)
                            <a href="{{ route('destinations.show', $child->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[78vw] sm:w-[280px] h-48 relative overflow-hidden group snap-start block !rounded-2xl">
                                <img src="{{ $child->featured_image_url }}" alt="{{ $child->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom flex items-end p-5">
                                    <span class="font-serif text-white font-semibold text-xl ab-text-shadow">{{ $child->name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif

            <!-- Packages in Destination -->
            <section>
                <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
                    <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Packages in {{ $destination->name }}</h2>
                    <a href="{{ route('packages.index', ['destination' => $destination->slug]) }}" class="ab-btn-outline !py-2 text-xs">Filter All Trips →</a>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                    @forelse ($packages as $package)
                        <article class="ab-carousel-card-light !rounded-2xl overflow-hidden flex flex-col group">
                            <a href="{{ route('packages.show', $package->slug) }}" class="relative h-52 overflow-hidden block">
                                <img src="{{ $package->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $package->name }}" loading="lazy">
                                <span class="absolute top-3 left-3 bg-white/95 text-brand-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full tabular-nums">{{ $package->duration_days }} days</span>
                            </a>
                            <div class="p-6 flex-1 flex flex-col justify-between gap-4">
                                <div>
                                    <h3 class="font-serif text-2xl font-semibold text-brand-primary group-hover:text-brand-accent transition">{{ $package->name }}</h3>
                                    <p class="text-sm text-brand-muted mt-2 line-clamp-2">{{ $package->short_description }}</p>
                                </div>
                                <div class="pt-4 border-t border-brand-primary/10 flex items-center justify-between gap-3">
                                    <p class="text-brand-primary font-bold text-xl tabular-nums">
                                        @if ($package->is_price_on_request)
                                            On request
                                        @else
                                            {{ $package->currency }} {{ number_format($package->final_price) }}
                                        @endif
                                    </p>
                                    <a href="{{ route('packages.show', $package->slug) }}" class="ab-btn-primary !py-2 !px-4 text-xs">View Details</a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="col-span-full text-center text-brand-muted py-14 bg-white rounded-2xl border border-brand-primary/15">
                            No packages available for this destination yet.
                        </div>
                    @endforelse
                </div>
                <div class="mt-8">{{ $packages->links() }}</div>
            </section>

            <!-- Explore Other Destinations Carousel -->
            @if (isset($otherDestinations) && $otherDestinations->isNotEmpty())
                <section x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Explore More Destinations</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-5 pb-3">
                        @foreach ($otherDestinations as $other)
                            <a href="{{ route('destinations.show', $other->slug) }}"
                                class="ab-carousel-card-light flex-shrink-0 w-[78vw] sm:w-[270px] h-44 relative overflow-hidden group snap-start block !rounded-2xl">
                                <img src="{{ $other->featured_image_url }}" alt="{{ $other->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                <div class="absolute inset-0 ab-scrim-bottom flex items-end p-4">
                                    <span class="font-serif text-xl text-white font-semibold ab-text-shadow">{{ $other->name }}</span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <div x-show="lightbox" x-cloak @click="lightbox = null" @keydown.escape.window="lightbox = null"
            class="fixed inset-0 z-[110] bg-brand-dark/90 flex items-center justify-center p-4">
            <img :src="lightbox" alt="Gallery preview" class="max-h-[90vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain" @click.stop>
            <button type="button" @click="lightbox = null" aria-label="Close preview"
                class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl leading-none flex items-center justify-center">&times;</button>
        </div>
    </div>
@endsection
