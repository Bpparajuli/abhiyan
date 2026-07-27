@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Transports</h1>
        <a href="{{ route('admin.transports.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Add New Transport
        </a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Route</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Price/Person</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Capacity</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($transports as $transport)
                    <tr class="{{ $transport->trashed() ? 'bg-gray-50' : '' }}">
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs rounded-full capitalize 
                        @if ($transport->type == 'bus') bg-blue-100 text-blue-800
                        @elseif($transport->type == 'train') bg-green-100 text-green-800
                        @elseif($transport->type == 'taxi') bg-yellow-100 text-yellow-800
                        @else bg-gray-100 text-gray-800 @endif">
                                {{ $transport->type }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $transport->name }}</div>
                            <div class="text-sm text-gray-500">{{ $transport->company_name ?? 'N/A' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm">{{ $transport->from_location }} → {{ $transport->to_location }}</span>
                            @if ($transport->distance_km)
                                <div class="text-xs text-gray-500">{{ $transport->distance_km }} km •
                                    {{ $transport->duration_hours }} hrs</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">${{ number_format($transport->price_per_person) }}</td>
                        <td class="px-6 py-4">{{ $transport->capacity ?? 'Unlimited' }}</td>
                        <td class="px-6 py-4">
                            @if ($transport->trashed())
                                <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">Deleted</span>
                            @elseif($transport->is_active)
                                <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">Active</span>
                            @else
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">Inactive</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            @if (!$transport->trashed())
                                <a href="{{ route('admin.transports.edit', $transport) }}"
                                    class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                                <form action="{{ route('admin.transports.destroy', $transport) }}" method="POST"
                                    class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this transport?')">Delete</button>
                                </form>
                            @else
                                <form action="{{ route('admin.transports.restore', $transport->id) }}" method="POST"
                                    class="inline">
                                    @csrf @method('PUT')
                                    <button type="submit" class="text-green-600 hover:text-green-900 mr-3">Restore</button>
                                </form>
                                <form action="{{ route('admin.transports.force-delete', $transport->id) }}" method="POST"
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
    <div class="mt-4">{{ $transports->links() }}</div>
@endsection
