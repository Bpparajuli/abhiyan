@extends('layouts.admin')

@section('content')
    <h1 class="text-2xl font-bold text-gray-900 mb-6">Post Balanced Journal Entry</h1>
    <div class="bg-white rounded-lg shadow p-6 max-w-4xl" x-data="{
        lines: [
            { chart_of_account_id: '', debit: 0, credit: 0, description: '' },
            { chart_of_account_id: '', debit: 0, credit: 0, description: '' }
        ],
        totalDebit() { return this.lines.reduce((s, l) => s + (parseFloat(l.debit) || 0), 0); },
        totalCredit() { return this.lines.reduce((s, l) => s + (parseFloat(l.credit) || 0), 0); },
        balanced() { return this.totalDebit() > 0 && Math.abs(this.totalDebit() - this.totalCredit()) < 0.01; }
    }">
        <form method="POST" action="{{ route('admin.accounting.journals.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                <div><label class="block text-gray-700 mb-1">Entry Date *</label><input type="date" name="entry_date" value="{{ date('Y-m-d') }}" required class="w-full rounded-md border-gray-300"></div>
                <div class="md:col-span-2"><label class="block text-gray-700 mb-1">Description *</label><input type="text" name="description" required placeholder="e.g., Capital deposit or monthly rent accrual" class="w-full rounded-md border-gray-300"></div>
            </div>

            <div class="border-t pt-4 space-y-2">
                <div class="flex justify-between items-center">
                    <h2 class="font-semibold">Journal Lines</h2>
                    <button type="button" @click="lines.push({ chart_of_account_id: '', debit: 0, credit: 0, description: '' })" class="text-sm text-indigo-600 hover:underline">+ Add Line</button>
                </div>
                <template x-for="(line, i) in lines" :key="i">
                    <div class="grid grid-cols-12 gap-2 items-center text-sm">
                        <select :name="`lines[${i}][chart_of_account_id]`" x-model="line.chart_of_account_id" required class="col-span-4 rounded-md border-gray-300 text-sm">
                            <option value="">Select Account...</option>
                            @foreach ($accounts as $acct)
                                <option value="{{ $acct->id }}">{{ $acct->code }} — {{ $acct->name }}</option>
                            @endforeach
                        </select>
                        <input :name="`lines[${i}][description]`" x-model="line.description" placeholder="Memo" class="col-span-3 rounded-md border-gray-300 text-sm">
                        <input type="number" step="0.01" min="0" :name="`lines[${i}][debit]`" x-model="line.debit" placeholder="Debit" class="col-span-2 rounded-md border-gray-300 text-sm">
                        <input type="number" step="0.01" min="0" :name="`lines[${i}][credit]`" x-model="line.credit" placeholder="Credit" class="col-span-2 rounded-md border-gray-300 text-sm">
                        <button type="button" @click="if (lines.length > 2) lines.splice(i, 1)" class="col-span-1 text-red-600">&times;</button>
                    </div>
                </template>
            </div>

            <div class="bg-gray-50 p-3 rounded flex justify-between items-center text-sm font-mono">
                <span>Total Debit: <strong x-text="totalDebit().toFixed(2)"></strong></span>
                <span>Total Credit: <strong x-text="totalCredit().toFixed(2)"></strong></span>
                <span :class="balanced() ? 'text-green-700 font-bold' : 'text-red-600 font-bold'" x-text="balanced() ? 'BALANCED' : 'OUT OF BALANCE'"></span>
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('admin.accounting.journals.index') }}" class="px-4 py-2 border rounded-md text-gray-700">Cancel</a>
                <button type="submit" :disabled="!balanced()" class="px-5 py-2 bg-indigo-600 text-white rounded-md disabled:opacity-50 hover:bg-indigo-700">Post Entry</button>
            </div>
        </form>
    </div>
@endsection
