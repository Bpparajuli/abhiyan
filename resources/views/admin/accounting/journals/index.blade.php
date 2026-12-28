@extends('layouts.admin')

@section('content')
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Journal Entries (General Ledger)</h1>
        <a href="{{ route('admin.accounting.journals.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">+ New Journal Entry</a>
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Entry #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Debit / Credit</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse ($entries as $entry)
                    <tr>
                        <td class="px-6 py-3"><a href="{{ route('admin.accounting.journals.show', $entry) }}" class="font-mono font-semibold text-indigo-600 hover:underline">{{ $entry->entry_number }}</a></td>
                        <td class="px-6 py-3">{{ $entry->entry_date->format('M d, Y') }}</td>
                        <td class="px-6 py-3">{{ $entry->description }}</td>
                        <td class="px-6 py-3 text-right font-mono">{{ $entry->currency }} {{ number_format($entry->total_debit, 2) }}</td>
                        <td class="px-6 py-3"><span class="px-2 py-0.5 rounded-full text-xs {{ $entry->status === 'posted' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }} uppercase">{{ $entry->status }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No journal entries posted yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $entries->links() }}</div>
@endsection
