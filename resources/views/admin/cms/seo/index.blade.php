@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">SEO Audit &amp; Revision History</h1>
        <div class="flex gap-2 text-sm">
            <a href="{{ route('seo.sitemap') }}" target="_blank" class="border px-3 py-1.5 rounded hover:bg-white">sitemap.xml</a>
            <a href="{{ route('seo.robots') }}" target="_blank" class="border px-3 py-1.5 rounded hover:bg-white">robots.txt</a>
            <a href="{{ route('blog.rss') }}" target="_blank" class="border px-3 py-1.5 rounded hover:bg-white">RSS Feed</a>
        </div>
    </div>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6 text-sm">
        <div class="bg-white rounded-lg shadow p-4"><div class="text-gray-500 text-xs">Packages Missing Meta</div><div class="text-2xl font-bold text-amber-600">{{ $audit['packages_missing_meta'] }}</div></div>
        <div class="bg-white rounded-lg shadow p-4"><div class="text-gray-500 text-xs">Destinations Missing Meta</div><div class="text-2xl font-bold text-amber-600">{{ $audit['destinations_missing_meta'] }}</div></div>
        <div class="bg-white rounded-lg shadow p-4"><div class="text-gray-500 text-xs">Media Missing Alt Text</div><div class="text-2xl font-bold text-red-600">{{ $audit['images_missing_alt'] }}</div></div>
        <div class="bg-white rounded-lg shadow p-4"><div class="text-gray-500 text-xs">Active Redirects</div><div class="text-2xl font-bold text-indigo-600">{{ $audit['active_redirects'] }}</div></div>
        <div class="bg-white rounded-lg shadow p-4"><div class="text-gray-500 text-xs">Saved Revisions</div><div class="text-2xl font-bold text-emerald-600">{{ $audit['content_revisions'] }}</div></div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <div class="px-5 py-3 border-b font-semibold">Recent Content Revisions</div>
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <tbody class="divide-y divide-gray-200">
                @forelse ($recentRevisions as $rev)
                    <tr>
                        <td class="px-5 py-3">{{ class_basename($rev->revisionable_type) }} #{{ $rev->revisionable_id }}</td>
                        <td class="px-5 py-3 text-gray-600">{{ $rev->summary }}</td>
                        <td class="px-5 py-3 text-xs text-gray-500">{{ $rev->created_at->diffForHumans() }}</td>
                        <td class="px-5 py-3 text-right">
                            <form method="POST" action="{{ route('admin.cms.revisions.restore', $rev) }}">@csrf<button class="text-indigo-600 text-xs font-semibold hover:underline">Restore</button></form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-6 text-center text-gray-500">No revisions saved yet. Revisions are recorded automatically whenever pages are updated.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
