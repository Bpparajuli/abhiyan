@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')

@push('styles')
    <style>
        .page-content { color: #374151; line-height: 1.8; font-size: 1.05rem; }
        .page-content p { margin: 0 0 1.1rem; }
        .page-content h1, .page-content h2, .page-content h3, .page-content h4 { font-family: 'Playfair Display', Georgia, serif; color: #002366; font-weight: 600; line-height: 1.25; margin: 1.8rem 0 0.9rem; }
        .page-content h1 { font-size: 2.15rem; }
        .page-content h2 { font-size: 1.65rem; }
        .page-content h3 { font-size: 1.35rem; }
        .page-content ul, .page-content ol { margin: 0 0 1.1rem 1.5rem; padding: 0; }
        .page-content ul { list-style: disc; }
        .page-content ol { list-style: decimal; }
        .page-content li { margin: 0.35rem 0; }
        .page-content a { color: #1c50a7; text-decoration: underline; text-underline-offset: 3px; }
        .page-content blockquote { border-left: 4px solid #1c50a7; background: #F2EFE9; margin: 1.2rem 0; padding: 0.9rem 1.25rem; color: #002366; font-style: italic; }
        .page-content img { max-width: 100%; height: auto; border-radius: 0.75rem; margin: 1rem 0; }
    </style>
@endpush

@if ($page->custom_css)
    @push('styles')
        <style>{!! $page->custom_css !!}</style>
    @endpush
@endif

@section('content')
    <div class="bg-white">
        @foreach ($page->sections ?? [] as $section)
            @switch($section['type'] ?? 'text')
                @case('hero')
                    @php
                        $bgColor = trim((string) ($section['bg_color'] ?? '#111827'));
                        $isValidColor = (bool) preg_match('/^(#[0-9a-fA-F]{3,8}|rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}(\s*,\s*(0|1|0?\.\d+))?\s*\))$/', $bgColor);
                        $heroImg = !empty($section['image']) ? media_url($section['image']) : '';
                    @endphp
                    <div class="relative bg-cover bg-center py-24 {{ !$isValidColor ? $bgColor : '' }}"
                        style="{{ $isValidColor ? 'background-color:' . e($bgColor) . ';' : '' }}{{ $heroImg ? 'background-image:url(\'' . e($heroImg) . '\');' : '' }}">
                        @if ($heroImg)
                            <div class="absolute inset-0 ab-scrim-hero"></div>
                        @endif
                        <div class="relative max-w-4xl mx-auto px-6 text-center text-white">
                            <h1 class="font-serif text-4xl md:text-5xl lg:text-6xl font-semibold mb-4 ab-text-shadow">{{ $section['title'] ?? '' }}</h1>
                            @if (!empty($section['subtitle']))
                                <p class="text-lg md:text-xl mb-8 max-w-2xl mx-auto text-brand-ivory/95 ab-text-shadow">{{ $section['subtitle'] }}</p>
                            @endif
                            @if (!empty($section['button_text']))
                                <a href="{{ $section['button_link'] ?? '#' }}" class="ab-btn-light !px-8 !py-3.5 text-base">
                                    {{ $section['button_text'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @break

                @case('text')
                    <div class="container mx-auto px-4 py-12 max-w-3xl">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-gray-900 mb-6">{{ $section['title'] }}</h2>
                        @endif
                        <div class="page-content max-w-none">
                            {!! \App\Support\HtmlSanitizer::clean($section['content'] ?? '') !!}
                        </div>
                    </div>
                @break

                @case('image')
                    @php
                        $align = $section['alignment'] ?? 'center';
                        $alignClass = match ($align) {
                            'left' => 'mr-auto text-left',
                            'right' => 'ml-auto text-right',
                            default => 'mx-auto text-center',
                        };
                    @endphp
                    <div class="container mx-auto px-4 py-10 max-w-4xl">
                        <figure class="{{ $alignClass }}">
                            @if (!empty($section['image']))
                                <img src="{{ media_url($section['image']) }}" alt="{{ $section['caption'] ?? '' }}"
                                    class="rounded-xl shadow-md max-h-[600px] {{ $align === 'center' ? 'mx-auto' : ($align === 'right' ? 'ml-auto' : '') }}">
                            @endif
                            @if (!empty($section['caption']))
                                <figcaption class="text-sm text-gray-500 mt-3">{{ $section['caption'] }}</figcaption>
                            @endif
                        </figure>
                    </div>
                @break

                @case('features')
                    <div class="container mx-auto px-4 py-12">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-center text-gray-900 mb-12">{{ $section['title'] }}</h2>
                        @endif
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            @foreach ((array) ($section['features'] ?? []) as $feature)
                                <div class="text-center p-6 rounded-xl bg-gray-50">
                                    <div class="text-4xl mb-4">{{ $feature['icon'] ?? '🌟' }}</div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $feature['title'] ?? '' }}</h3>
                                    <p class="text-gray-600">{{ $feature['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @break

                @case('cta')
                    <div class="bg-brand-primary py-16">
                        <div class="max-w-4xl mx-auto px-6 text-center text-white">
                            <h2 class="font-serif text-3xl md:text-4xl font-semibold mb-4">{{ $section['title'] ?? '' }}</h2>
                            @if (!empty($section['description']))
                                <p class="text-lg mb-8 max-w-2xl mx-auto text-brand-ivory/90">{{ $section['description'] }}</p>
                            @endif
                            @if (!empty($section['button_text']))
                                <a href="{{ $section['button_link'] ?? '#' }}" class="ab-btn-light !px-8 !py-3.5 text-base">
                                    {{ $section['button_text'] }}
                                </a>
                            @endif
                        </div>
                    </div>
                @break

                @case('contact')
                    <div class="container mx-auto px-4 py-12 max-w-3xl">
                        <h2 class="text-3xl font-bold text-center mb-8">{{ $section['title'] ?? 'Contact Us' }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <div>
                                <h3 class="font-semibold mb-4">Get in Touch</h3>
                                <p class="text-gray-600">{{ ($section['address'] ?? '') ?: content('contact.address') }}</p>
                                <p class="text-gray-600 mt-2">{{ ($section['email'] ?? '') ?: content('contact.email') }}</p>
                                <p class="text-gray-600">{{ ($section['phone'] ?? '') ?: content('contact.phone') }}</p>
                            </div>
                            <div>
                                <form action="{{ route('contact.store') }}" method="POST" class="space-y-3">
                                    @csrf
                                    <input type="text" name="name" placeholder="Your Name *" required class="w-full rounded-md border-gray-300">
                                    <input type="email" name="email" placeholder="Your Email *" required class="w-full rounded-md border-gray-300">
                                    <input type="hidden" name="subject" value="{{ $page->title }} Inquiry">
                                    <textarea name="message" rows="4" placeholder="Your Message *" required class="w-full rounded-md border-gray-300"></textarea>
                                    <button type="submit" class="ab-btn-primary !rounded-xl !px-6 !py-2.5">Send Message</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @break

                @case('gallery')
                    @php
                        $rawImages = $section['images'] ?? [];
                        $galleryImages = is_array($rawImages)
                            ? array_values(array_filter($rawImages))
                            : array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $rawImages) ?: [])));
                    @endphp
                    <div class="container mx-auto px-4 py-12">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-center text-gray-900 mb-8">{{ $section['title'] }}</h2>
                        @endif
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach ($galleryImages as $image)
                                <img src="{{ media_url($image) }}" alt="{{ $section['title'] ?? 'Gallery image' }}" class="w-full h-56 object-cover rounded-xl shadow-sm" loading="lazy">
                            @endforeach
                        </div>
                    </div>
                @break

                @case('testimonials')
                    @php
                        $pageTestimonials = \App\Models\Content\Testimonial::approved()->featured()->limit(6)->get();
                    @endphp
                    <div class="bg-gray-50 py-14">
                        <div class="container mx-auto px-4">
                            <h2 class="text-3xl font-bold text-center text-gray-900 mb-10">{{ $section['title'] ?? 'What Our Travelers Say' }}</h2>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                                @forelse ($pageTestimonials as $t)
                                    <div class="bg-white rounded-xl shadow-sm p-6">
                                        <p class="text-gray-700 italic mb-4">"{{ $t->testimonial }}"</p>
                                        <div class="font-semibold text-gray-900">{{ $t->customer_name }}</div>
                                        <div class="text-xs text-gray-500">{{ $t->location ?? 'Traveler' }}</div>
                                    </div>
                                @empty
                                    <p class="col-span-full text-center text-gray-500 text-sm">No approved testimonials yet.</p>
                                @endforelse
                            </div>
                        </div>
                    </div>
                @break

                @case('packages')
                    @php
                        $pagePackages = \App\Models\Travel\Package::active()->featured()->limit(3)->get();
                        if ($pagePackages->isEmpty()) {
                            $pagePackages = \App\Models\Travel\Package::active()->limit(3)->get();
                        }
                    @endphp
                    <div class="container mx-auto px-4 py-14">
                        <h2 class="font-serif text-3xl font-semibold text-center text-brand-primary mb-10">{{ $section['title'] ?? 'Featured Packages' }}</h2>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach ($pagePackages as $pkg)
                                <a href="{{ route('packages.show', $pkg->slug) }}" class="ab-carousel-card-light overflow-hidden block !rounded-2xl group">
                                    <img src="{{ $pkg->featured_image_url }}" alt="{{ $pkg->name }}" class="w-full h-48 object-cover group-hover:scale-105 transition duration-500">
                                    <div class="p-5">
                                        <h3 class="font-serif font-semibold text-xl text-brand-primary">{{ $pkg->name }}</h3>
                                        <p class="text-sm text-brand-muted mt-1 line-clamp-2">{{ $pkg->short_description }}</p>
                                        <p class="text-brand-primary font-bold mt-3 tabular-nums">${{ number_format($pkg->final_price) }}</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @break
            @endswitch

            @if (!empty($section['custom_css']))
                <style>{!! $section['custom_css'] !!}</style>
            @endif
        @endforeach
    </div>
@endsection
