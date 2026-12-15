@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')

@push('styles')
    <style>
        .page-content { color: #374151; line-height: 1.8; font-size: 1.05rem; }
        .page-content p { margin: 0 0 1.1rem; }
        .page-content h1, .page-content h2, .page-content h3, .page-content h4 { color: #111827; font-weight: 700; line-height: 1.3; margin: 1.8rem 0 0.9rem; }
        .page-content h1 { font-size: 2rem; }
        .page-content h2 { font-size: 1.5rem; }
        .page-content h3 { font-size: 1.25rem; }
        .page-content ul, .page-content ol { margin: 0 0 1.1rem 1.5rem; padding: 0; }
        .page-content ul { list-style: disc; }
        .page-content ol { list-style: decimal; }
        .page-content li { margin: 0.35rem 0; }
        .page-content a { color: #4f46e5; text-decoration: underline; }
        .page-content blockquote { border-left: 4px solid #c7d2fe; background: #f5f3ff; margin: 1.2rem 0; padding: 0.8rem 1.2rem; color: #3730a3; font-style: italic; }
        .page-content img { max-width: 100%; height: auto; border-radius: 0.5rem; }
    </style>
@endpush

@if ($page->custom_css)
    @section('styles')
        <style>
            {!! $page->custom_css !!}
        </style>
    @endsection
@endif

@section('content')
    <div class="bg-white">
        @foreach ($page->sections ?? [] as $section)
            @switch($section['type'])
                @case('hero')
                    <div class="relative bg-cover bg-center py-24 {{ $section['bg_color'] ?? 'bg-gray-900' }}"
                        style="background-image: url('{{ $section['image'] ?? '' }}')">
                        <div class="container mx-auto px-4 text-center text-white">
                            <h1 class="text-4xl md:text-5xl font-bold mb-4">{{ $section['title'] ?? '' }}</h1>
                            <p class="text-xl mb-8">{{ $section['subtitle'] ?? '' }}</p>
                            @if (!empty($section['button_text']))
                                <a href="{{ $section['button_link'] ?? '#' }}"
                                    class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 inline-block">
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

                @case('features')
                    <div class="container mx-auto px-4 py-12">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-center mb-12">{{ $section['title'] }}</h2>
                        @endif
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                            @foreach ($section['features'] ?? [] as $feature)
                                <div class="text-center">
                                    <div class="text-4xl mb-4">{{ $feature['icon'] ?? '🌟' }}</div>
                                    <h3 class="text-xl font-semibold mb-2">{{ $feature['title'] ?? '' }}</h3>
                                    <p class="text-gray-600">{{ $feature['description'] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @break

                @case('cta')
                    <div class="bg-indigo-600 py-16">
                        <div class="container mx-auto px-4 text-center text-white">
                            <h2 class="text-3xl font-bold mb-4">{{ $section['title'] ?? '' }}</h2>
                            <p class="text-xl mb-8">{{ $section['description'] ?? '' }}</p>
                            @if (!empty($section['button_text']))
                                <a href="{{ $section['button_link'] ?? '#' }}"
                                    class="bg-white text-indigo-600 px-8 py-3 rounded-lg hover:bg-gray-100 inline-block font-semibold">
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
                                <p class="text-gray-600">{{ $section['address'] ?? '' }}</p>
                                <p class="text-gray-600 mt-2">{{ $section['email'] ?? '' }}</p>
                                <p class="text-gray-600">{{ $section['phone'] ?? '' }}</p>
                            </div>
                            <div>
                                <form action="{{ route('contact.store') }}" method="POST">
                                    @csrf
                                    <input type="text" name="name" placeholder="Your Name"
                                        class="w-full mb-3 rounded-md border-gray-300">
                                    <input type="email" name="email" placeholder="Your Email"
                                        class="w-full mb-3 rounded-md border-gray-300">
                                    <textarea name="message" rows="4" placeholder="Your Message" class="w-full mb-3 rounded-md border-gray-300"></textarea>
                                    <button type="submit"
                                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Send
                                        Message</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @break

                @case('gallery')
                    <div class="container mx-auto px-4 py-12">
                        @if (!empty($section['title']))
                            <h2 class="text-3xl font-bold text-center mb-8">{{ $section['title'] }}</h2>
                        @endif
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach ($section['images'] ?? [] as $image)
                                <img src="{{ Storage::url($image) }}" class="w-full h-48 object-cover rounded-lg">
                            @endforeach
                        </div>
                    </div>
                @break
            @endswitch

            @if (!empty($section['custom_css']))
                <style>
                    {!! $section['custom_css'] !!}
                </style>
            @endif
        @endforeach
    </div>
@endsection
