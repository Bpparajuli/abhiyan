@extends('layouts.app')

@section('title', $post->title)
@section('meta_description', Str::limit($post->excerpt, 160))

@push('styles')
    <style>
        .blog-content { color: #374151; line-height: 1.8; font-size: 1.05rem; }
        .blog-content p { margin: 0 0 1.1rem; }
        .blog-content h1, .blog-content h2, .blog-content h3, .blog-content h4 { color: #111827; font-weight: 700; line-height: 1.3; margin: 1.8rem 0 0.9rem; }
        .blog-content h1 { font-size: 1.9rem; }
        .blog-content h2 { font-size: 1.55rem; }
        .blog-content h3 { font-size: 1.3rem; }
        .blog-content h4 { font-size: 1.15rem; }
        .blog-content ul, .blog-content ol { margin: 0 0 1.1rem 1.5rem; padding: 0; }
        .blog-content ul { list-style: disc; }
        .blog-content ol { list-style: decimal; }
        .blog-content li { margin: 0.35rem 0; }
        .blog-content a { color: #4f46e5; text-decoration: underline; }
        .blog-content blockquote { border-left: 4px solid #c7d2fe; background: #f5f3ff; margin: 1.2rem 0; padding: 0.8rem 1.2rem; color: #3730a3; font-style: italic; }
        .blog-content img { max-width: 100%; height: auto; border-radius: 0.5rem; margin: 1rem 0; }
        .blog-content pre { background: #111827; color: #f9fafb; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; }
        .blog-content code { background: #f3f4f6; padding: 0.1rem 0.3rem; border-radius: 0.25rem; font-size: 0.9em; }
        .blog-content table { width: 100%; border-collapse: collapse; margin: 1rem 0; }
        .blog-content th, .blog-content td { border: 1px solid #e5e7eb; padding: 0.5rem 0.75rem; text-align: left; }
        .blog-content hr { border: 0; border-top: 1px solid #e5e7eb; margin: 1.5rem 0; }
    </style>
@endpush

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="bg-white rounded-lg shadow overflow-hidden">
                <img src="{{ $post->featured_image_url }}" class="w-full h-96 object-cover" alt="{{ $post->title }}">

                <div class="p-8">
                    <div class="text-sm text-gray-500 mb-4">
                        @if ($post->published_at)
                            {{ $post->published_at->format('F d, Y') }} •
                        @endif
                        {{ $post->category ?? 'Travel' }} • {{ number_format($post->views) }} views
                    </div>

                    <h1 class="text-3xl font-bold text-gray-900 mb-6">{{ $post->title }}</h1>

                    <div class="blog-content max-w-none">
                        {!! $post->rendered_content !!}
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
