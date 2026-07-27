@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Blog Posts</h1>
        <a href="{{ route('admin.blog.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Write New Post
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <select name="status" class="w-full rounded-md border-gray-300">
                    <option value="">All Status</option>
                    <option value="draft" @selected(request('status') == 'draft')>Draft</option>
                    <option value="published" @selected(request('status') == 'published')>Published</option>
                    <option value="archived" @selected(request('status') == 'archived')>Archived</option>
                </select>
            </div>
            <div>
                <select name="category" class="w-full rounded-md border-gray-300">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('category') == $cat)>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
            </div>
            <div>
                <a href="{{ route('admin.blog.index') }}"
                    class="w-full block text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Posts Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Category</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Author</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Views</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($posts as $post)
                    <tr class="{{ $post->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4">
                            <img src="{{ $post->featured_image_url }}" class="w-12 h-12 object-cover rounded">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $post->title }}</div>
                            <div class="text-xs text-gray-500">{{ $post->created_at->format('M d, Y') }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs bg-gray-100 rounded-full">{{ $post->category ?? 'Uncategorized' }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $post->author->name }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $post->status_badge }}">
                                {{ ucfirst($post->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">{{ number_format($post->views) }}</td>
                        <td class="px-6 py-4 text-right">
                            @if (!$post->trashed())
                                <a href="{{ route('blog.show', $post->slug) }}"
                                    class="text-blue-600 hover:text-blue-900 mr-3" target="_blank">View</a>
                                <a href="{{ route('admin.blog.edit', $post) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.blog.destroy', $post) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this post?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.blog.restore', $post->id) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.blog.force-delete', $post->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Permanently delete?')">Permanent</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
@endsection
