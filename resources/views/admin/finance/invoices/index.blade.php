@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Invoices</h1>
        <a href="{{ route('admin.finance.invoices.create') }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Generate Invoice
        </a>
    </div>

    <!-- Status Filters -->
    <div class="flex space-x-2 mb-6">
        <a href="{{ route('admin.finance.invoices.index') }}"
            class="px-4 py-2 rounded-md {{ !request('status') ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">All</a>
        <a href="{{ route('admin.finance.invoices.index', ['status' => 'draft']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'draft' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Draft</a>
        <a href="{{ route('admin.finance.invoices.index', ['status' => 'sent']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'sent' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Sent</a>
        <a href="{{ route('admin.finance.invoices.index', ['status' => 'paid']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'paid' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Paid</a>
        <a href="{{ route('admin.finance.invoices.index', ['status' => 'overdue']) }}"
            class="px-4 py-2 rounded-md {{ request('status') == 'overdue' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700' }}">Overdue</a>
    </div>

    <!-- Invoices Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Invoice #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Issue Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($invoices as $invoice)
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm">{{ $invoice->invoice_number }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $invoice->customer_name }}</div>
                            <div class="text-xs text-gray-500">{{ $invoice->customer_email }}</div>
                        </td>
                        <td class="px-6 py-4 text-sm">{{ $invoice->issue_date->format('M d, Y') }}</td>
                        <td
                            class="px-6 py-4 text-sm {{ $invoice->due_date < now() && $invoice->status != 'paid' ? 'text-red-600' : '' }}">
                            {{ $invoice->due_date->format('M d, Y') }}
                        </td>
                        <td class="px-6 py-4 text-right font-semibold">${{ number_format($invoice->total_amount, 2) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $invoice->status_badge }} capitalize">
                                {{ $invoice->status }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.finance.invoices.show', $invoice) }}"
                                class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                            <a href="{{ route('admin.finance.invoices.pdf', $invoice) }}"
                                class="text-green-600 hover:text-green-900 mr-3">PDF</a>
                            @if (in_array($invoice->status, ['draft', 'sent', 'overdue']))
                                <button onclick="openPaymentModal({{ $invoice->id }})"
                                    class="text-indigo-600 hover:text-indigo-900">Mark Paid</button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-12 text-center text-gray-500">No invoices found.</td>
                    </tr>
                @endforelse
            </tbody>
    </div>
    </div>

    <div class="mt-4">{{ $invoices->links() }}</div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold mb-4">Mark Invoice as Paid</h3>
            <form id="paymentForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Account</label>
                        <select name="account_id" required class="mt-1 block w-full rounded-md border-gray-300">
                            @foreach (\App\Models\Finance\Account::active()->get() as $account)
                                <option value="{{ $account->id }}">{{ $account->name }} (Balance:
                                    ${{ number_format($account->balance, 2) }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-3">
                        <button type="button" onclick="closePaymentModal()"
                            class="px-4 py-2 border rounded-md hover:bg-gray-50">Cancel</button>
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Confirm
                            Payment</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openPaymentModal(invoiceId) {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
            document.getElementById('paymentForm').action = `/admin/finance/invoices/${invoiceId}/mark-paid`;
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
        }
    </script>
@endsection
