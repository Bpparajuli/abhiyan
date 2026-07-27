@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Rentals</h1>
        <a href="{{ route('admin.rentals.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add New Rental
        </a>
    </div>

    <div class="mb-4">
        <form method="GET" class="inline-block">
            <select name="type" onchange="this.form.submit()" class="rounded-md border-gray-300">
                <option value="">All Types</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected(request('type') == $type)>{{ ucfirst($type) }}</option>
                @endforeach
            </select>
        </form>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Location</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price/Day</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($rentals as $rental)
                    <tr class="{{ $rental->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $rental->type_badge }} capitalize">
                                {{ $rental->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $rental->display_name }}</div>
                            <div class="text-sm text-gray-500">{{ $rental->brand }} {{ $rental->model }}
                                ({{ $rental->year }})</div>
                        </td>
                        <td class="px-6 py-4">{{ $rental->location }}</td>
                        <td class="px-6 py-4">${{ number_format($rental->price_per_day) }}/day</td>
                        <td class="px-6 py-4">{{ $rental->quantity_available }} units</td>
                        <td class="px-6 py-4">
                            @if ($rental->trashed())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                            @elseif($rental->is_available)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Available</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Not
                                    Available</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$rental->trashed())
                                <a href="{{ route('admin.rentals.edit', $rental) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.rentals.destroy', $rental) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this rental?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.rentals.restore', $rental->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.rentals.force-delete', $rental->id) }}" method="POST"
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
    <div class="mt-4">{{ $rentals->links() }}</div>
@endsection
