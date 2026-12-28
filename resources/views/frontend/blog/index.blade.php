@extends('layouts.app')

@section('content')
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="container mx-auto px-4">
            <h1 class="text-3xl font-bold text-gray-900 mb-8">{{ content('blog.title') }}</h1>

            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                <!-- Main Content -->
                <div class="lg:col-span-3">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @foreach ($posts as $post)
                            <div class="bg-white rounded-lg shadow overflow-hidden hover:shadow-lg transition">
                                <img src="{{ $post->featured_image_url }}" class="w-full h-48 object-cover"
                                    alt="{{ $post->title }}">
                                <div class="p-6">
                                    <div class="text-sm text-gray-500 mb-2">
                                        {{ $post->published_at->format('M d, Y') }} • {{ $post->category ?? 'Travel' }}
                                    </div>
                                    <h2 class="text-xl font-semibold mb-2">
                                        <a href="{{ route('blog.show', $post->slug) }}"
                                            class="hover:text-indigo-600">{{ $post->title }}</a>
                                    </h2>
                                    <p class="text-gray-600 mb-4">{{ Str::limit($post->excerpt, 120) }}</p>
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                        class="text-indigo-600 hover:text-indigo-800 font-medium">Read More →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $posts->links() }}</div>
                </div>

                <!-- Sidebar -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4">Search</h3>
                        <form method="GET" class="flex">
                            <input type="text" name="search" placeholder="Search posts..."
                                value="{{ request('search') }}" class="flex-1 rounded-l-md border-gray-300">
                            <button type="submit"
                                class="bg-indigo-600 text-white px-4 rounded-r-md hover:bg-indigo-700">Go</button>
                        </form>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6 mb-6">
                        <h3 class="text-lg font-semibold mb-4">Categories</h3>
                        <ul class="space-y-2">
                            @foreach ($categories as $cat)
                                <li>
                                    <a href="{{ route('blog.index', ['category' => $cat]) }}"
                                        class="text-gray-600 hover:text-indigo-600">
                                        {{ $cat }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="bg-white rounded-lg shadow p-6">
                        <h3 class="text-lg font-semibold mb-4">Recent Posts</h3>
                        <ul class="space-y-3">
                            @foreach ($recentPosts as $recent)
                                <li>
                                    <a href="{{ route('blog.show', $recent->slug) }}"
                                        class="text-gray-600 hover:text-indigo-600">
                                        {{ Str::limit($recent->title, 50) }}
                                    </a>
                                    <div class="text-xs text-gray-400">{{ $recent->published_at->diffForHumans() }}</div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
