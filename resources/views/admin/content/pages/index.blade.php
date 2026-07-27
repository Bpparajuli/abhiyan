@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pages</h1>
        <a href="{{ route('admin.pages.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Create New Page
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Slug</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Template</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($pages as $page)
                    <tr class="{{ $page->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4 font-medium">{{ $page->name }}</td>
                        <td class="px-6 py-4">{{ $page->title }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $page->slug }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs bg-gray-100 rounded-full">{{ ucfirst(str_replace('_', ' ', $page->template)) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @if ($page->trashed())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                            @elseif($page->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$page->trashed())
                                <a href="{{ route('page.show', $page->slug) }}"
                                    class="text-blue-600 hover:text-blue-900 mr-3" target="_blank">View</a>
                                <a href="{{ route('admin.pages.edit', $page) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.pages.destroy', $page) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this page?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.pages.restore', $page->id) }}" method="POST" class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.pages.force-delete', $page->id) }}" method="POST"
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
    </div>
@endsection
