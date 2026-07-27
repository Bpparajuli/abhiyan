@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tour Guides</h1>
        <a href="{{ route('admin.guides.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add New Guide
        </a>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <select name="language" class="w-full rounded-md border-gray-300">
                    <option value="">All Languages</option>
                    @foreach ($allLanguages as $lang)
                        <option value="{{ $lang }}" @selected(request('language') == $lang)>{{ $lang }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <select name="specialization" class="w-full rounded-md border-gray-300">
                    <option value="">All Specializations</option>
                    @foreach ($allSpecializations as $spec)
                        <option value="{{ $spec }}" @selected(request('specialization') == $spec)>{{ $spec }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
            </div>
            <div>
                <a href="{{ route('admin.guides.index') }}"
                    class="w-full block text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Guides Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Photo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Languages</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specializations</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Daily Rate</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Experience</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($guides as $guide)
                    <tr class="{{ $guide->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4">
                            @if ($guide->profile_image)
                                <img src="{{ $guide->profile_image_url }}" class="w-10 h-10 rounded-full object-cover">
                            @else
                                <div class="w-10 h-10 rounded-full bg-gray-200 flex items-center justify-center">📷</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $guide->name }}</div>
                            <div class="text-sm text-gray-500">{{ $guide->email ?? 'No email' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach (array_slice($guide->languages ?? [], 0, 2) as $lang)
                                    <span class="px-1 py-0.5 text-xs bg-gray-100 rounded">{{ $lang }}</span>
                                @endforeach
                                @if (count($guide->languages ?? []) > 2)
                                    <span
                                        class="px-1 py-0.5 text-xs bg-gray-100 rounded">+{{ count($guide->languages) - 2 }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach (array_slice($guide->specializations ?? [], 0, 2) as $spec)
                                    <span
                                        class="px-1 py-0.5 text-xs bg-blue-100 text-blue-800 rounded">{{ $spec }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 font-semibold">${{ number_format($guide->daily_rate, 2) }}/day</td>
                        <td class="px-6 py-4">{{ $guide->years_experience }} years</td>
                        <td class="px-6 py-4">
                            @if ($guide->trashed())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                            @elseif($guide->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                            @endif
                            @if ($guide->is_featured)
                                <span
                                    class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800 ml-1">Featured</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$guide->trashed())
                                <a href="{{ route('admin.guides.edit', $guide) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.guides.destroy', $guide) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this guide?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.guides.restore', $guide->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.guides.force-delete', $guide->id) }}" method="POST"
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
    <div class="mt-4">{{ $guides->links() }}</div>
@endsection
