@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Destinations</h1>
        <a href="{{ route('admin.destinations.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add Destination
        </a>
    </div>

    <form method="GET" class="bg-white rounded-lg shadow p-4 mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search name or slug"
            class="rounded-md border-gray-300">
        <select name="classification" class="rounded-md border-gray-300">
            <option value="">All classifications</option>
            <option value="domestic" @selected($classification === 'domestic')>Domestic</option>
            <option value="international" @selected($classification === 'international')>International</option>
        </select>
        <select name="status" class="rounded-md border-gray-300">
            <option value="">All statuses</option>
            <option value="active" @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
        <div class="flex space-x-2">
            <button type="submit"
                class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
            <a href="{{ route('admin.destinations.index') }}"
                class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
        </div>
    </form>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Classification</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Packages</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Order</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($rows as $row)
                        @php($destination = $row['destination'])
                        <tr class="{{ $destination->is_active ? '' : 'bg-gray-50' }}">
                            <td class="px-6 py-4">
                                <div style="padding-left: {{ $row['depth'] * 20 }}px">
                                    <div class="font-medium text-gray-900">
                                        @if ($destination->is_featured)
                                            <span class="text-yellow-500">★</span>
                                        @endif
                                        {{ $destination->name }}
                                    </div>
                                    <div class="text-xs text-gray-400">/destinations/{{ $destination->slug }}</div>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ $destination->type ?: '-' }}</td>
                            <td class="px-6 py-4 text-sm text-gray-600 capitalize">{{ $destination->classification ?: '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm">{{ $destination->packages_count }}</td>
                            <td class="px-6 py-4 text-sm">{{ $destination->display_order }}</td>
                            <td class="px-6 py-4">
                                @if ($destination->is_active)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                <a href="{{ route('destinations.show', $destination->slug) }}" target="_blank"
                                    class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                                <a href="{{ route('admin.destinations.edit', $destination) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.destinations.toggle-active', $destination) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    <button type="submit"
                                        class="text-yellow-600 hover:text-yellow-800 mr-3">{{ $destination->is_active ? 'Deactivate' : 'Activate' }}</button>
                                </form>
                                <form action="{{ route('admin.destinations.destroy', $destination) }}" method="POST"
                                    class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this destination?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-8 text-center text-gray-500">No destinations found. Add your
                                first destination.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
