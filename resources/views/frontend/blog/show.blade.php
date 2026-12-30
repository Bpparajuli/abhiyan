@extends('layouts.app')

@section('title', $post->title . ' — ' . content('site.name', 'Abhiyan'))
@section('meta_description', Str::limit($post->excerpt, 160))

@push('styles')
    <style>
        .blog-content { color: #1F2937; line-height: 1.85; font-size: 1.05rem; }
        .blog-content p { margin: 0 0 1.2rem; }
        .blog-content h1, .blog-content h2, .blog-content h3, .blog-content h4 { font-family: 'Playfair Display', Georgia, serif; color: #002366; font-weight: 600; line-height: 1.28; margin: 2rem 0 0.9rem; }
        .blog-content h1 { font-size: 2rem; }
        .blog-content h2 { font-size: 1.65rem; }
        .blog-content h3 { font-size: 1.35rem; }
        .blog-content h4 { font-size: 1.15rem; }
        .blog-content ul, .blog-content ol { margin: 0 0 1.2rem 1.5rem; padding: 0; }
        .blog-content ul { list-style: disc; }
        .blog-content ol { list-style: decimal; }
        .blog-content li { margin: 0.4rem 0; }
        .blog-content a { color: #1c50a7; text-decoration: underline; text-underline-offset: 3px; }
        .blog-content blockquote { border-left: 4px solid #1c50a7; background: #F2EFE9; margin: 1.4rem 0; padding: 1rem 1.3rem; color: #002366; font-style: italic; border-radius: 0 0.75rem 0.75rem 0; }
        .blog-content img { max-width: 100%; height: auto; border-radius: 0.75rem; margin: 1.2rem 0; }
        .blog-content pre { background: #070E1A; color: #F4F1EA; padding: 1rem 1.25rem; border-radius: 0.75rem; overflow-x: auto; }
        .blog-content code { background: #F2EFE9; color: #002366; padding: 0.15rem 0.35rem; border-radius: 0.25rem; font-size: 0.9em; }
        .blog-content table { width: 100%; border-collapse: collapse; margin: 1.2rem 0; }
        .blog-content th, .blog-content td { border: 1px solid rgba(0, 35, 102, 0.15); padding: 0.6rem 0.8rem; text-align: left; }
        .blog-content hr { border: 0; border-top: 1px solid rgba(0, 35, 102, 0.15); margin: 1.75rem 0; }
    </style>
@endpush

@section('content')
    @php
        $readMinutes = max(1, (int) ceil(str_word_count(strip_tags((string) $post->content)) / 220));
    @endphp

    <article class="bg-brand-offwhite min-h-screen">
        <!-- Magazine Hero Banner -->
        <header class="relative min-h-[420px] sm:min-h-[480px] flex items-end bg-brand-dark overflow-hidden">
            <img src="{{ $post->featured_image_url }}" class="absolute inset-0 w-full h-full object-cover" alt="{{ $post->title }}">
            <div class="absolute inset-0 ab-scrim-hero"></div>
            <div class="relative z-10 max-w-4xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-24 pb-12 text-white">
                <nav class="flex flex-wrap items-center gap-2 text-xs text-brand-ivory/80 mb-5">
                    <a href="{{ route('home') }}" class="hover:text-white">Home</a>
                    <span>/</span>
                    <a href="{{ route('blog.index') }}" class="hover:text-white">Blog</a>
                    <span>/</span>
                    <span class="text-brand-ivory font-medium">{{ $post->category ?? 'Travel' }}</span>
                </nav>
                <span class="inline-block bg-brand-accent/85 text-white text-xs font-semibold px-3 py-1 rounded-full mb-4">{{ $post->category ?? 'Travel' }}</span>
                <h1 class="font-serif text-3xl sm:text-5xl font-semibold ab-text-shadow leading-tight">{{ $post->title }}</h1>
                <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm text-brand-ivory/85 mt-5 tabular-nums">
                    @if ($post->published_at)
                        <span>{{ $post->published_at->format('F d, Y') }}</span>
                    @endif
                    <span>•</span>
                    <span>{{ $readMinutes }} min read</span>
                    <span>•</span>
                    <span>{{ number_format($post->views) }} views</span>
                </div>
            </div>
        </header>

        <!-- Article Body -->
        <div class="max-w-4xl mx-auto px-4 sm:px-6 py-12">
            <div class="bg-white rounded-2xl border border-brand-primary/15 shadow-sm p-6 sm:p-10">
                @if ($post->excerpt)
                    <p class="font-serif text-xl text-brand-primary leading-relaxed mb-8 pb-6 border-b border-brand-primary/10">{{ $post->excerpt }}</p>
                @endif

                <div class="blog-content max-w-none">
                    {!! $post->rendered_content !!}
                </div>

                <div class="mt-10 pt-6 border-t border-brand-primary/10 flex flex-wrap items-center justify-between gap-4">
                    <div class="flex flex-wrap gap-2">
                        @if (is_array($post->tags))
                            @foreach ($post->tags as $tag)
                                <span class="px-3 py-1 bg-brand-beige text-brand-primary rounded-full text-xs font-semibold">#{{ $tag }}</span>
                            @endforeach
                        @endif
                    </div>
                    <button type="button"
                        onclick="navigator.clipboard?.writeText(window.location.href).then(() => window.showAbToast('Article link copied!'))"
                        class="ab-btn-outline !py-1.5 !px-4 text-xs">
                        Share Link
                    </button>
                </div>
            </div>

            @if ($relatedPosts->count())
                <section class="mt-14" x-data="abCarousel({ stepRatio: 0.85 })">
                    <div class="flex items-center justify-between gap-4 mb-6">
                        <h2 class="font-serif text-2xl sm:text-3xl text-brand-primary">Related Stories</h2>
                        <div class="flex items-center gap-2">
                            <button type="button" @click="prev()" :disabled="!canPrev" aria-label="Previous story" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <button type="button" @click="next()" :disabled="!canNext" aria-label="Next story" class="ab-carousel-btn-light !w-10 !h-10">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    </div>
                    <div x-ref="track" @scroll.debounce.50ms="recalc()" class="ab-carousel-track gap-6 pb-3">
                        @foreach ($relatedPosts as $related)
                            <article class="ab-carousel-card-light flex-shrink-0 w-[84vw] sm:w-[300px] overflow-hidden flex flex-col snap-start !rounded-2xl group">
                                <a href="{{ route('blog.show', $related->slug) }}" class="block h-40 overflow-hidden">
                                    <img src="{{ $related->featured_image_url }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" alt="{{ $related->title }}" loading="lazy">
                                </a>
                                <div class="p-4 flex-1 flex flex-col justify-between gap-2">
                                    <h3 class="font-serif text-lg text-brand-primary group-hover:text-brand-accent transition line-clamp-2">
                                        <a href="{{ route('blog.show', $related->slug) }}">{{ $related->title }}</a>
                                    </h3>
                                    <a href="{{ route('blog.show', $related->slug) }}" class="text-xs font-semibold text-brand-accent hover:text-brand-primary">Read More →</a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </article>
@endsection
