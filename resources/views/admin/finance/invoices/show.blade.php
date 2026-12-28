@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">Invoice #{{ $invoice->invoice_number }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.finance.invoices.pdf', $invoice) }}"
                    class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">Download PDF</a>
                @if (in_array($invoice->status, ['draft', 'sent', 'overdue']))
                    <button onclick="openPaymentModal()"
                        class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Mark as Paid</button>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <!-- Invoice Header -->
        <div class="p-6 border-b">
            <div class="flex justify-between">
                <div>
                    <h2 class="text-xl font-bold text-gray-800">TRAVEL AGENCY</h2>
                    <p class="text-gray-600">123 Travel Street<br>Kathmandu, Nepal<br>info@travelagency.com</p>
                </div>
                <div class="text-right">
                    <p class="text-sm text-gray-500">Invoice Number</p>
                    <p class="text-xl font-mono font-bold">{{ $invoice->invoice_number }}</p>
                    <p class="text-sm text-gray-500 mt-2">Issue Date: {{ $invoice->issue_date->format('M d, Y') }}</p>
                    <p class="text-sm text-gray-500">Due Date: {{ $invoice->due_date->format('M d, Y') }}</p>
                </div>
            </div>
        </div>

        <!-- Bill To -->
        <div class="p-6 border-b">
            <h3 class="font-semibold text-gray-800 mb-2">Bill To:</h3>
            <p class="text-gray-700">{{ $invoice->customer_name }}<br>{{ $invoice->customer_email }}</p>
        </div>

        <!-- Items Table -->
        <div class="p-6">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2">Description</th>
                        <th class="text-right py-2">Quantity</th>
                        <th class="text-right py-2">Unit Price</th>
                        <th class="text-right py-2">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($invoice->items as $item)
                        <tr class="border-b">
                            <td class="py-2">{{ $item['description'] }}</td>
                            <td class="text-right py-2">{{ $item['quantity'] }}</td>
                            <td class="text-right py-2">${{ number_format($item['unit_price'], 2) }}</td>
                            <td class="text-right py-2">${{ number_format($item['total'], 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right py-2 font-semibold">Subtotal:</td>
                        <td class="text-right py-2">${{ number_format($invoice->subtotal, 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="3" class="text-right py-2 font-semibold">Tax (13%):</td>
                        <td class="text-right py-2">${{ number_format($invoice->tax, 2) }}</td>
                    </tr>
                    <tr class="border-t">
                        <td colspan="3" class="text-right py-2 text-xl font-bold">Total:</td>
                        <td class="text-right py-2 text-xl font-bold text-indigo-600">
                            ${{ number_format($invoice->total_amount, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($invoice->notes)
            <div class="p-6 bg-gray-50 border-t">
                <h3 class="font-semibold mb-2">Notes:</h3>
                <p class="text-gray-600">{{ $invoice->notes }}</p>
            </div>
        @endif
    </div>

    <!-- Payment Modal -->
    <div id="paymentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4">
            <h3 class="text-lg font-semibold mb-4">Mark Invoice as Paid</h3>
            <form method="POST" action="{{ route('admin.finance.invoices.mark-paid', $invoice) }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Select Account</label>
                        <select name="account_id" required class="mt-1 block w-full rounded-md border-gray-300">
                            @foreach ($accounts as $account)
                                <option value="{{ $account->id }}">{{ $account->name }} (Balance:
                                    {{ $account->currency ?: 'USD' }} {{ number_format((float) $account->balance, 2) }})</option>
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
        function openPaymentModal() {
            document.getElementById('paymentModal').classList.remove('hidden');
            document.getElementById('paymentModal').classList.add('flex');
        }

        function closePaymentModal() {
            document.getElementById('paymentModal').classList.add('hidden');
            document.getElementById('paymentModal').classList.remove('flex');
        }
    </script>
@endsection
