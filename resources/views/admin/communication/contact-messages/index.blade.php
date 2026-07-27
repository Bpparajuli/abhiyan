@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Contact Messages</h1>
    </div>

    <div class="flex space-x-2 mb-6">
        <a href="{{ route('admin.contact-messages.index') }}"
            class="px-4 py-2 rounded-md {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All
            ({{ $counts['unread'] + $counts['read'] + $counts['replied'] }})</a>
        <a href="{{ route('admin.contact-messages.index', ['status' => 'unread']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'unread' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Unread
            ({{ $counts['unread'] }})</a>
        <a href="{{ route('admin.contact-messages.index', ['status' => 'read']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'read' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Read
            ({{ $counts['read'] }})</a>
        <a href="{{ route('admin.contact-messages.index', ['status' => 'replied']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'replied' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Replied
            ({{ $counts['replied'] }})</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">From</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Subject</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($messages as $message)
                    <tr class="{{ !$message->is_read ? 'bg-blue-50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $message->name }}</div>
                            <div class="text-sm text-gray-500">{{ $message->email }}</div>
                        </td>
                        <td class="px-6 py-4">{{ Str::limit($message->subject, 50) }}</td>
                        <td class="px-6 py-4">
                            <span
                                class="px-2 py-1 text-xs rounded-full 
                        @if ($message->status == 'unread') bg-red-100 text-red-800
                        @elseif($message->status == 'read') bg-yellow-100 text-yellow-800
                        @else bg-green-100 text-green-800 @endif">
                                {{ ucfirst($message->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $message->created_at->format('M d, Y h:i A') }}</td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.contact-messages.show', $message) }}"
                                class="text-indigo-600 hover:text-indigo-900">View</a>
                            <form action="{{ route('admin.contact-messages.destroy', $message) }}" method="POST"
                                class="inline ml-3">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-900"
                                    onclick="return confirm('Delete this message?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="px-6 py-3 border-t">{{ $messages->links() }}</div>
    </div>
@endsection
