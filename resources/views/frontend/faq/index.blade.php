@extends('layouts.app')

@section('title', 'Frequently Asked Questions')
@section('meta_description', 'Find answers to common questions about our travel services, booking process,
    cancellations, and more.')

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-gray-900">{{ content('faqs.title') }}</h1>
                <p class="text-gray-600 mt-2">Find answers to common questions about our services</p>
            </div>

            @foreach ($categories as $category)
                <div class="mb-8">
                    <h2 class="text-xl font-semibold text-gray-800 mb-4 pb-2 border-b">{{ $category }}</h2>
                    <div class="space-y-4">
                        @foreach ($faqs->where('category', $category) as $faq)
                            <div class="bg-white rounded-lg shadow" x-data="{ open: false }">
                                <button @click="open = !open" class="w-full text-left p-4 focus:outline-none">
                                    <div class="flex justify-between items-center">
                                        <span class="font-medium text-gray-900">{{ $faq->question }}</span>
                                        <svg class="w-5 h-5 text-gray-500 transform transition-transform"
                                            :class="{ 'rotate-180': open }" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 9l-7 7-7-7"></path>
                                        </svg>
                                    </div>
                                </button>
                                <div x-show="open" x-collapse class="px-4 pb-4 text-gray-600 border-t pt-3">
                                    {!! nl2br(e($faq->answer)) !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            <div class="bg-brand-beige rounded-lg p-6 text-center mt-8">
                <h3 class="text-lg font-semibold mb-2">Still have questions?</h3>
                <p class="text-gray-600 mb-4">Can't find the answer you're looking for? Please contact our support team.</p>
                <a href="{{ route('contact') }}"
                    class="bg-brand-primary text-white px-6 py-2 rounded-lg hover:bg-brand-accent">Contact Us</a>
            </div>
        </div>
    </div>
@endsection
