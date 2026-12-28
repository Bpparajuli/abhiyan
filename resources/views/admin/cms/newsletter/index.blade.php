@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Newsletter Subscribers</h1>
            <p class="text-sm text-gray-500">Active subscribers: <strong>{{ $activeCount }}</strong></p>
        </div>
        <a href="{{ route('admin.cms.newsletter.export') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-emerald-700">Export CSV</a>
    </div>
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr><th class="px-5 py-3 text-left">Email</th><th class="px-5 py-3 text-left">Name</th><th class="px-5 py-3 text-left">Status</th><th class="px-5 py-3 text-left">Source</th><th class="px-5 py-3 text-left">Subscribed</th></tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($subscribers as $sub)
                    <tr>
                        <td class="px-5 py-3">{{ $sub->email }}</td>
                        <td class="px-5 py-3">{{ $sub->name ?? '—' }}</td>
                        <td class="px-5 py-3 capitalize">{{ $sub->status }}</td>
                        <td class="px-5 py-3 text-xs">{{ $sub->source }}</td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ optional($sub->subscribed_at)->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">No subscribers yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
