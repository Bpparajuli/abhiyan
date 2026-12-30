@extends('layouts.app')

@section('title', $faq->question)

@section('content')
    <div class="bg-brand-offwhite min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-lg shadow p-6">
                <h1 class="text-2xl font-bold text-gray-900 mb-4">{{ $faq->question }}</h1>
                <div class="prose max-w-none">
                    {!! nl2br(e($faq->answer)) !!}
                </div>
                <div class="mt-6 pt-4 border-t">
                    <a href="{{ route('faqs.index') }}" class="text-brand-accent hover:text-brand-primary-dark">← Back to FAQs</a>
                </div>
            </div>
        </div>
    </div>
@endsection
