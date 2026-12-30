@extends('layouts.app')

@section('title', $package->seo_title ?: $package->name)
@section('meta_description', $package->meta_description ?: \Illuminate\Support\Str::limit($package->short_description, 155))

@section('content')
    <div x-data="{ lightbox: null }" class="bg-brand-offwhite min-h-screen">
        <!-- Full-Bleed Hero Banner -->
        <section class="relative min-h-[430px] sm:min-h-[500px] flex items-end bg-brand-dark overflow-hidden">
            <img src="{{ $package->featured_image_url }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $package->name }}">
            <div class="absolute inset-0 ab-scrim-hero"></div>
            <div class="relative z-10 max-w-[1380px] w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 text-white">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-ivory/80 mb-5">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span>/</span>
                    <a href="{{ route('packages.index') }}" class="hover:text-white">Packages</a>
                    <span>/</span>
                    <span class="text-brand-ivory font-medium">{{ $package->name }}</span>
                </nav>

                <div class="flex flex-wrap items-center gap-2 mb-4">
                    @if ($package->category)
                        <span class="bg-brand-accent/80 text-white text-xs font-semibold px-3 py-1 rounded-full">{{ $package->category }}</span>
                    @endif
                    @if ($package->difficulty_level)
                        <span class="bg-white/20 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full capitalize">{{ $package->difficulty_level }}</span>
                    @endif
                    @if ($package->tour_type)
                        <span class="bg-brand-secondary/90 text-white text-xs font-semibold px-3 py-1 rounded-full capitalize">{{ $package->tour_type }}</span>
                    @endif
                </div>

                <h1 class="font-serif text-4xl sm:text-5xl lg:text-6xl font-semibold ab-text-shadow max-w-4xl leading-tight">{{ $package->name }}</h1>
                <p class="text-brand-ivory/90 mt-3 text-base sm:text-lg max-w-2xl ab-text-shadow">{{ $package->short_description }}</p>

                @if ($package->destinations->isNotEmpty())
                    <div class="flex flex-wrap gap-2 mt-5">
                        @foreach ($package->destinations as $destination)
                            <a href="{{ route('destinations.show', $destination->slug) }}"
                                class="text-xs px-3 py-1 rounded-full border transition {{ $destination->pivot->is_primary ? 'bg-brand-ivory text-brand-primary border-brand-ivory font-bold' : 'bg-brand-dark/50 text-brand-ivory border-brand-ivory/30 hover:border-brand-ivory' }}">
                                {{ $destination->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <!-- Main Content + Sticky Booking Sidebar -->
        <div class="max-w-[1380px] mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                <!-- Left Column -->
                <div class="lg:col-span-8 space-y-8">
                    <!-- Quick Facts Strip -->
                    <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5 grid grid-cols-2 sm:grid-cols-4 gap-5">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Duration</p>
                            <p class="font-serif text-xl text-brand-primary font-semibold mt-1 tabular-nums">{{ $package->duration_days }}D / {{ $package->duration_nights }}N</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Group Size</p>
                            <p class="font-serif text-xl text-brand-primary font-semibold mt-1 tabular-nums">
                                {{ $package->min_group_size ?? 1 }}–{{ $package->max_group_size ?? 16 }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Difficulty</p>
                            <p class="font-serif text-xl text-brand-primary font-semibold mt-1 capitalize">{{ $package->difficulty_level ?: 'Moderate' }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-brand-muted">Destination</p>
                            <p class="font-serif text-xl text-brand-primary font-semibold mt-1 truncate">{{ $package->destination ?: 'Nepal' }}</p>
                        </div>
                    </div>

                    @if (count($package->gallery_image_urls))
                        <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-5">
                            <h2 class="font-serif text-2xl text-brand-primary mb-4">Trip Gallery</h2>
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                @foreach ($package->gallery_with_meta as $image)
                                    <button type="button" @click="lightbox = @js($image['url'])" class="group text-left block overflow-hidden rounded-xl border border-brand-primary/15">
                                        <img src="{{ $image['url'] }}" alt="{{ $image['caption'] ?: $package->name }}"
                                            class="w-full h-28 object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                                        @if ($image['caption'])
                                            <span class="block px-2 py-1 text-[11px] text-brand-muted truncate">{{ $image['caption'] }}</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <!-- Overview -->
                    <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-4">Overview</h2>
                        <div class="text-brand-dark/90 leading-relaxed whitespace-pre-line text-[15px] max-w-[72ch]">{{ $package->full_description }}</div>

                        @if (is_array($package->activities) && count($package->activities))
                            <div class="mt-6 pt-6 border-t border-brand-primary/10">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-3">Activities Included</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($package->activities as $activity)
                                        <span class="text-xs font-semibold bg-brand-beige text-brand-primary px-3 py-1.5 rounded-full">{{ $activity }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        @if (is_array($package->best_season) && count($package->best_season))
                            <div class="mt-5">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-2">Best Season</h3>
                                <div class="flex flex-wrap gap-2">
                                    @foreach ($package->best_season as $season)
                                        <span class="text-xs font-medium border border-brand-secondary/30 text-brand-secondary-dark bg-emerald-50 px-3 py-1 rounded-full">{{ $season }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </section>

                    <!-- Day-by-Day Timeline Itinerary -->
                    @if (is_array($package->itinerary) && count($package->itinerary))
                        <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                            <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-6">Day-by-Day Itinerary</h2>
                            <ol class="relative border-l-2 border-brand-primary/20 ml-4 space-y-7">
                                @foreach ($package->itinerary as $day)
                                    <li class="pl-7 relative">
                                        <span class="absolute -left-[13px] top-0.5 w-6 h-6 rounded-full bg-brand-primary text-white text-[11px] font-bold flex items-center justify-center tabular-nums">
                                            {{ $day['day'] ?? $loop->iteration }}
                                        </span>
                                        <h3 class="font-serif text-xl text-brand-primary font-semibold">{{ $day['title'] ?? 'Day ' . $loop->iteration }}</h3>
                                        @if (!empty($day['location']))
                                            <p class="text-xs font-semibold text-brand-accent uppercase tracking-wider mt-0.5">{{ $day['location'] }}</p>
                                        @endif
                                        @if (!empty($day['description']))
                                            <p class="text-sm text-brand-muted leading-relaxed whitespace-pre-line mt-2">{{ $day['description'] }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-2 mt-3">
                                            @if (!empty($day['activities']))
                                                <span class="text-[11px] font-medium bg-brand-beige text-brand-primary px-2.5 py-1 rounded-full">{{ $day['activities'] }}</span>
                                            @endif
                                            @if (!empty($day['accommodation']))
                                                <span class="text-[11px] font-medium bg-brand-offwhite border border-brand-primary/15 text-brand-dark px-2.5 py-1 rounded-full">Stay: {{ $day['accommodation'] }}</span>
                                            @endif
                                            @if (!empty($day['meals']))
                                                <span class="text-[11px] font-medium bg-emerald-50 border border-brand-secondary/20 text-brand-secondary-dark px-2.5 py-1 rounded-full">Meals: {{ $day['meals'] }}</span>
                                            @endif
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </section>
                    @endif

                    <!-- Inclusions & Exclusions -->
                    @if ((is_array($package->inclusions) && count($package->inclusions)) || (is_array($package->exclusions) && count($package->exclusions)))
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @if (is_array($package->inclusions) && count($package->inclusions))
                                <div class="bg-white rounded-2xl border border-brand-secondary/25 shadow-sm p-6">
                                    <h2 class="font-serif text-2xl text-brand-secondary-dark mb-4">What's Included</h2>
                                    <ul class="space-y-2.5 text-sm text-brand-dark/90">
                                        @foreach ($package->inclusions as $item)
                                            <li class="flex items-start gap-2.5">
                                                <svg class="w-5 h-5 text-brand-secondary shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            @if (is_array($package->exclusions) && count($package->exclusions))
                                <div class="bg-white rounded-2xl border border-red-200 shadow-sm p-6">
                                    <h2 class="font-serif text-2xl text-red-800 mb-4">Not Included</h2>
                                    <ul class="space-y-2.5 text-sm text-brand-dark/90">
                                        @foreach ($package->exclusions as $item)
                                            <li class="flex items-start gap-2.5">
                                                <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                <span>{{ $item }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                    @endif

                    <!-- Important Details -->
                    @php
                        $infos = [
                            'Important Notes' => $package->important_notes,
                            'Travel Requirements' => $package->travel_requirements,
                            'Cancellation Policy' => $package->cancellation_policy,
                            'Booking Conditions' => $package->booking_conditions,
                        ];
                    @endphp
                    @if (collect($infos)->filter()->count())
                        <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8 grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($infos as $label => $value)
                                @if ($value)
                                    <div>
                                        <h3 class="font-serif text-xl text-brand-primary mb-2">{{ $label }}</h3>
                                        <p class="text-sm text-brand-muted whitespace-pre-line leading-relaxed">{{ $value }}</p>
                                    </div>
                                @endif
                            @endforeach
                        </section>
                    @endif

                    <!-- FAQs -->
                    @if (is_array($package->faqs) && count($package->faqs))
                        <section class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-8">
                            <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary mb-5">Frequently Asked Questions</h2>
                            <div class="space-y-3">
                                @foreach ($package->faqs as $faq)
                                    <details class="group bg-brand-offwhite border border-brand-primary/15 rounded-xl p-4 open:bg-brand-beige/60 transition">
                                        <summary class="font-semibold text-sm text-brand-primary cursor-pointer flex justify-between items-center gap-3 list-none">
                                            <span>{{ $faq['question'] ?? '' }}</span>
                                            <svg class="w-4 h-4 text-brand-accent shrink-0 transition group-open:rotate-180" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                                        </summary>
                                        <p class="text-brand-muted mt-2.5 text-sm leading-relaxed">{{ $faq['answer'] ?? '' }}</p>
                                    </details>
                                @endforeach
                            </div>
                        </section>
                    @endif
                </div>

                <!-- Right Sticky Booking Card -->
                <aside class="lg:col-span-4 lg:sticky lg:top-24 space-y-5">
                    <div class="bg-white rounded-2xl border-2 border-brand-primary/20 shadow-xl p-6 space-y-5">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-muted mb-1">Trip Price</p>
                            @if ($package->is_price_on_request)
                                <div class="font-serif text-3xl font-bold text-brand-primary">Price on Request</div>
                            @elseif ($package->discount_price)
                                <div class="flex items-baseline gap-2.5 flex-wrap tabular-nums">
                                    <span class="font-serif text-4xl font-bold text-brand-primary">{{ $package->currency }} {{ number_format($package->discount_price) }}</span>
                                    <span class="text-brand-muted line-through text-base">{{ $package->currency }} {{ number_format($package->price) }}</span>
                                </div>
                                @if ($package->price > $package->discount_price)
                                    <span class="inline-block mt-2 text-xs font-bold bg-brand-secondary text-white px-2.5 py-0.5 rounded-full tabular-nums">
                                        Save {{ $package->currency }} {{ number_format($package->price - $package->discount_price) }}
                                    </span>
                                @endif
                            @else
                                <div class="font-serif text-4xl font-bold text-brand-primary tabular-nums">{{ $package->currency }} {{ number_format($package->price) }}</div>
                            @endif
                            <p class="text-xs text-brand-muted mt-1">Per person • Transparent pricing</p>
                        </div>

                        <div class="space-y-2.5 pt-4 border-t border-brand-primary/10">
                            <button type="button" onclick="window.addToCart('package', {{ $package->id }}, this)"
                                class="w-full ab-btn-primary !rounded-xl !py-3.5 text-base">
                                Book This Package
                            </button>
                            <a href="{{ route('calculator.index') }}" class="w-full ab-btn-outline !rounded-xl !py-3">
                                Estimate Custom Cost
                            </a>
                            <a href="{{ route('contact.index') }}" class="w-full text-center block text-xs font-semibold text-brand-accent hover:underline pt-1">
                                Have a question? Talk to a local specialist →
                            </a>
                        </div>

                        <ul class="pt-4 border-t border-brand-primary/10 space-y-2 text-xs text-brand-muted">
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Verified local guides &amp; support team
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Flexible departure &amp; custom itinerary options
                            </li>
                            <li class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-brand-secondary shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Secure online booking &amp; instant reference
                            </li>
                        </ul>
                    </div>
                </aside>
            </div>

            <!-- Related Packages Brand-Outlined Carousel -->
            @if ($relatedPackages->count())
                <section class="mt-16" x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl font-semibold text-brand-primary">Related Packages</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous related package" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next related package" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-3">
                        @foreach ($relatedPackages as $related)
                            <article class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-[330px] overflow-hidden flex flex-col snap-start !rounded-2xl group">
                                <a href="{{ route('packages.show', $related->slug) }}" class="block h-44 overflow-hidden relative">
                                    <img src="{{ $related->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                        alt="{{ $related->name }}" loading="lazy">
                                    <span class="absolute top-3 left-3 bg-white/95 text-brand-primary text-[11px] font-bold px-2.5 py-0.5 rounded-full tabular-nums">{{ $related->duration_days }} days</span>
                                </a>
                                <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                                    <h3 class="font-serif text-xl font-semibold text-brand-primary group-hover:text-brand-accent transition">{{ $related->name }}</h3>
                                    <div class="pt-3 border-t border-brand-primary/10 flex items-center justify-between gap-2">
                                        <p class="text-brand-primary font-bold tabular-nums">
                                            @if ($related->is_price_on_request)
                                                On request
                                            @else
                                                {{ $related->currency }} {{ number_format($related->final_price) }}
                                            @endif
                                        </p>
                                        <a href="{{ route('packages.show', $related->slug) }}" class="text-brand-accent text-sm font-semibold hover:text-brand-primary transition">Details →</a>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <!-- Lightbox Modal -->
        <div x-show="lightbox" x-cloak @click="lightbox = null" @keydown.escape.window="lightbox = null"
            class="fixed inset-0 z-[110] bg-brand-dark/90 flex items-center justify-center p-4">
            <img :src="lightbox" alt="Gallery preview" class="max-h-[90vh] max-w-[92vw] rounded-2xl shadow-2xl object-contain" @click.stop>
            <button type="button" @click="lightbox = null" aria-label="Close preview"
                class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-white/25 text-white text-2xl leading-none flex items-center justify-center">&times;</button>
        </div>
    </div>
@endsection
