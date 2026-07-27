@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Hotels</h1>
        <a href="{{ route('admin.hotels.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add New Hotel
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Rating</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price/Night</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($hotels as $hotel)
                    <tr class="{{ $hotel->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4">
                            <img src="{{ $hotel->featured_image_url }}" class="w-12 h-12 object-cover rounded">
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $hotel->name }}</div>
                            <div class="text-sm text-gray-500">By: {{ $hotel->creator->name }}</div>
                        </td>
                        <td class="px-6 py-4">{{ $hotel->city }}, {{ $hotel->country }}</td>
                        <td class="px-6 py-4">
                            <span class="text-yellow-500">{!! $hotel->star_display !!}</span>
                        </td>
                        <td class="px-6 py-4">${{ number_format($hotel->base_price_per_night) }}</td>
                        <td class="px-6 py-4">
                            @if ($hotel->trashed())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                            @elseif($hotel->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$hotel->trashed())
                                <a href="{{ route('admin.hotels.edit', $hotel) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.hotels.destroy', $hotel) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.hotels.restore', $hotel->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.hotels.force-delete', $hotel->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Permanent delete?')">Permanent</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="mt-4">{{ $hotels->links() }}</div>
@endsection
