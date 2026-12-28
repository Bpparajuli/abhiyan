@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Journal {{ $journal->entry_number }}</h1>
            <p class="text-sm text-gray-500">{{ $journal->entry_date->format('M d, Y') }} • {{ $journal->description }}</p>
        </div>
        @if ($journal->status === 'posted')
            <form method="POST" action="{{ route('admin.accounting.journals.void', $journal) }}">
                @csrf
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-red-700">Void &amp; Reverse</button>
            </form>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Account</th>
                    <th class="px-6 py-3 text-left">Description</th>
                    <th class="px-6 py-3 text-right">Debit</th>
                    <th class="px-6 py-3 text-right">Credit</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($journal->lines as $line)
                    <tr>
                        <td class="px-6 py-3 font-medium">{{ $line->account->code }} — {{ $line->account->name }}</td>
                        <td class="px-6 py-3 text-gray-600">{{ $line->description }}</td>
                        <td class="px-6 py-3 text-right font-mono">{{ number_format((float) $line->debit, 2) }}</td>
                        <td class="px-6 py-3 text-right font-mono">{{ number_format((float) $line->credit, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-gray-50 font-bold font-mono">
                <tr>
                    <td colspan="2" class="px-6 py-3 text-right">Totals</td>
                    <td class="px-6 py-3 text-right">{{ number_format($journal->total_debit, 2) }}</td>
                    <td class="px-6 py-3 text-right">{{ number_format($journal->total_credit, 2) }}</td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
