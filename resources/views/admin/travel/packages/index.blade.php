@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Packages</h1>
        <a href="{{ route('admin.packages.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add New Package
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Image</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Destination</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Duration</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @foreach ($packages as $package)
                        <tr class="{{ $package->trashed() ? 'bg-gray-50' : '' }}">
                            <td class="px-6 py-4">
                                <img src="{{ $package->featured_image_url }}" class="w-12 h-12 object-cover rounded"
                                    alt="{{ $package->name }}">
                            </td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-900">{{ $package->name }}</div>
                                <div class="text-sm text-gray-500">By: {{ $package->creator->name }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $package->destination }}</td>
                            <td class="px-6 py-4">{{ $package->duration_days }} days</td>
                            <td class="px-6 py-4">
                                @if ($package->discount_price)
                                    <span class="line-through text-gray-400">${{ number_format($package->price) }}</span>
                                    <span
                                        class="text-green-600 font-bold">${{ number_format($package->discount_price) }}</span>
                                @else
                                    <span class="font-bold">${{ number_format($package->price) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                @if ($package->trashed())
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                                @elseif($package->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span
                                        class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                                @endif
                                @if ($package->is_featured)
                                    <span
                                        class="px-2 py-1 text-xs rounded-full bg-purple-100 text-purple-800 ml-1">Featured</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('packages.show', $package->slug) }}"
                                    class="text-blue-600 hover:text-blue-900 mr-3" target="_blank">View</a>
                                @if (!$package->trashed())
                                    <a href="{{ route('admin.packages.edit', $package) }}"
                                        class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Move to trash?')">Delete</button>
                                    </form>
                                @else
                                    <form action="{{ route('admin.packages.restore', $package->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit"
                                            class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                    </form>
                                    <form action="{{ route('admin.packages.force-delete', $package->id) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900"
                                            onclick="return confirm('Permanently delete? This cannot be undone.')">Permanent</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $packages->links() }}
    </div>
@endsection
