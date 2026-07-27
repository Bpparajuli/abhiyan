@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Email Inbox</h1>
        <a href="{{ route('admin.emails.compose') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Compose New
        </a>
    </div>

    <div class="flex space-x-4">
        <!-- Sidebar -->
        <div class="w-64 shrink-0">
            <div class="bg-white rounded-lg shadow p-4">
                <div class="space-y-2">
                    <a href="{{ route('admin.emails.inbox') }}"
                        class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.emails.inbox') ? 'bg-indigo-50 text-indigo-600' : 'hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Inbox
                        @if ($unreadCount > 0)
                            <span
                                class="ml-auto bg-red-500 text-white text-xs rounded-full px-2 py-0.5">{{ $unreadCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.emails.sent') }}"
                        class="flex items-center px-3 py-2 rounded-md {{ request()->routeIs('admin.emails.sent') ? 'bg-indigo-50 text-indigo-600' : 'hover:bg-gray-50' }}">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Sent
                    </a>
                </div>
            </div>
        </div>

        <!-- Email List -->
        <div class="flex-1 bg-white rounded-lg shadow overflow-hidden">
            <div class="divide-y divide-gray-200">
                @forelse($emails as $email)
                    <a href="{{ route('admin.emails.show', $email) }}"
                        class="block hover:bg-gray-50 transition {{ !$email->is_read ? 'bg-blue-50' : '' }}">
                        <div class="px-6 py-4">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2">
                                        @if (!$email->is_read)
                                            <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                        @endif
                                        <span class="font-medium">{{ $email->from_name ?? $email->from_email }}</span>
                                    </div>
                                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $email->subject }}</p>
                                    <p class="text-sm text-gray-500 mt-1">{{ Str::limit(strip_tags($email->body), 100) }}
                                    </p>
                                </div>
                                <div class="text-right text-xs text-gray-400">
                                    {{ $email->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="px-6 py-12 text-center text-gray-500">
                        No emails in inbox.
                    </div>
                @endforelse
            </div>
            <div class="px-6 py-3 border-t">
                {{ $emails->links() }}
            </div>
        </div>
    </div>
@endsection
