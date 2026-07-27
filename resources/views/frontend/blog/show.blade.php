@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', Str::limit($post->excerpt, 160))

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $post->featured_image_url }}" class="w-full h-96 object-cover" alt="{{ $post->title }}">

                <div class="p-8">
                    <div class="text-sm text-gray-500 mb-4">
                        {{ $post->published_at->format('F d, Y') }} • {{ $post->category ?? 'Travel' }} •
                        {{ number_format($post->views) }} views
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ $post->title }}</h1>

                    <div class="prose max-w-none">
                        {!! nl2br(e($post->content)) !!}
                    </div>

                    @if ($post->tags)
                        <div class="mt-6 pt-6 border-t flex flex-wrap gap-2">
                            @foreach ($post->tags as $tag)
                                <span
                                    class="px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-600">#{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            @if ($relatedPosts->count())
                <div class="mt-8">
                    <h3 class="text-xl font-semibold mb-4">Related Posts</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        @foreach ($relatedPosts as $related)
                            <div class="bg-white rounded-lg shadow overflow-hidden">
                                <img src="{{ $related->featured_image_url }}" class="w-full h-32 object-cover">
                                <div class="p-4">
                                    <h4 class="font-semibold">
                                        <a href="{{ route('blog.show', $related->slug) }}"
                                            class="hover:text-indigo-600">{{ Str::limit($related->title, 50) }}</a>
                                    </h4>
                                    <a href="{{ route('blog.show', $related->slug) }}" class="text-indigo-600 text-sm">Read
                                        More →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
