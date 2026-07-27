@extends('layouts.app')

@section('title', $page->meta_title ?? $page->title)
@section('meta_description', $page->meta_description ?? '')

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
                        <div class="prose max-w-none">
                            {!! nl2br(e($section['content'] ?? '')) !!}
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
