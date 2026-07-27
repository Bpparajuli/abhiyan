@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Contact Message</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-start mb-4">
                    <div>
                        <h2 class="text-xl font-semibold">{{ $contactMessage->subject }}</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            From: {{ $contactMessage->name }} ({{ $contactMessage->email }})<br>
                            Phone: {{ $contactMessage->phone ?? 'Not provided' }}
                        </p>
                    </div>
                    <span
                        class="px-2 py-1 text-xs rounded-full 
                    @if ($contactMessage->status == 'unread') bg-red-100 text-red-800
                    @elseif($contactMessage->status == 'read') bg-yellow-100 text-yellow-800
                    @else bg-green-100 text-green-800 @endif">
                        {{ ucfirst($contactMessage->status) }}
                    </span>
                </div>
                <div class="border-t pt-4">
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $contactMessage->message }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            @if ($contactMessage->status != 'replied')
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Reply to Message</h3>
                    <form method="POST" action="{{ route('admin.contact-messages.reply', $contactMessage) }}">
                        @csrf
                        <textarea name="reply_message" rows="6" required class="w-full rounded-md border-gray-300"
                            placeholder="Type your reply..."></textarea>
                        <button type="submit"
                            class="mt-3 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700">Send
                            Reply</button>
                    </form>
                </div>
            @endif

            @if ($contactMessage->reply_message)
                <div class="bg-green-50 rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-2">Reply Sent</h3>
                    <p class="text-gray-700 text-sm">{{ $contactMessage->reply_message }}</p>
                    <p class="text-xs text-gray-500 mt-2">Replied by: {{ $contactMessage->repliedBy->name ?? 'Unknown' }} on
                        {{ $contactMessage->replied_at->format('M d, Y h:i A') }}</p>
                </div>
            @endif
        </div>
    </div>
@endsection
