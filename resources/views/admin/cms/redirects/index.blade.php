@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">URL Redirect Manager (301 / 302)</h1>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg shadow overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-sm">
                <thead class="bg-gray-50">
                    <tr><th class="px-5 py-3 text-left">Source</th><th class="px-5 py-3 text-left">Target</th><th class="px-5 py-3 text-center">Code</th><th class="px-5 py-3 text-right">Hits</th><th class="px-5 py-3 text-right"></th></tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse ($redirects as $r)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs">{{ $r->source_path }}</td>
                            <td class="px-5 py-3 font-mono text-xs text-indigo-600">{{ $r->target_path }}</td>
                            <td class="px-5 py-3 text-center">{{ $r->status_code }}</td>
                            <td class="px-5 py-3 text-right">{{ $r->hits }}</td>
                            <td class="px-5 py-3 text-right"><form method="POST" action="{{ route('admin.cms.redirects.destroy', $r) }}">@csrf @method('DELETE')<button class="text-red-600 text-xs">Delete</button></form></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-6 text-center text-gray-500">No redirects configured.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="bg-white rounded-lg shadow p-6 h-fit">
            <h2 class="text-lg font-semibold mb-3">Add Redirect</h2>
            <form method="POST" action="{{ route('admin.cms.redirects.store') }}" class="space-y-3 text-sm">
                @csrf
                <input name="source_path" required placeholder="/old-package-url" class="w-full rounded-md border-gray-300">
                <input name="target_path" required placeholder="/packages/new-slug" class="w-full rounded-md border-gray-300">
                <select name="status_code" class="w-full rounded-md border-gray-300"><option value="301">301 Permanent</option><option value="302">302 Temporary</option></select>
                <input name="notes" placeholder="Reason / note" class="w-full rounded-md border-gray-300">
                <button class="w-full bg-indigo-600 text-white py-2 rounded-md">Save Redirect</button>
            </form>
        </div>
    </div>
@endsection
