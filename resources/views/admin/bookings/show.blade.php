@extends('layouts.admin')

@section('content')
    <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Booking #{{ $booking->booking_number }}</h1>
            <p class="text-sm text-gray-500 mt-1">
                Booked {{ optional($booking->booking_date)->format('M d, Y') }}
                @if ($booking->quote)
                    • From Quote <a href="{{ route('admin.crm.quotes.show', $booking->quote) }}" class="text-indigo-600 hover:underline">#{{ $booking->quote->quote_number }}</a>
                @endif
            </p>
        </div>
        <div class="flex flex-wrap gap-2">
            <form action="{{ route('admin.bookings.generate-invoice', $booking) }}" method="POST">
                @csrf
                <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 text-sm">Generate Invoice</button>
            </form>
            <a href="{{ route('admin.bookings.edit', $booking) }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 text-sm">Edit Booking</a>
            <button type="button" onclick="window.print()"
                class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700 text-sm">Print</button>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Customer Information -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Customer Information</h2>
                    @if ($booking->customer)
                        <a href="{{ route('admin.crm.customers.show', $booking->customer) }}" class="text-sm text-indigo-600 hover:underline">
                            Open 360° Profile ({{ $booking->customer->customer_code }}) →
                        </a>
                    @endif
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <p class="text-sm text-gray-500">Name</p>
                        <p class="font-medium">{{ $booking->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Email</p>
                        <p class="font-medium">{{ $booking->customer_email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Phone</p>
                        <p class="font-medium">{{ $booking->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Travelers</p>
                        <p class="font-medium">{{ $booking->number_of_travelers }} people</p>
                    </div>
                </div>
                @if ($booking->special_requests)
                    <div class="mt-4 pt-4 border-t">
                        <p class="text-sm text-gray-500">Special Requests</p>
                        <p class="text-sm text-gray-800">{{ $booking->special_requests }}</p>
                    </div>
                @endif
            </div>

            <!-- Booked Items -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Booked Items</h2>
                <div class="space-y-3">
                    @forelse ($summary['items'] as $item)
                        <div class="flex justify-between items-center border-b pb-3 last:border-b-0">
                            <div>
                                <span class="px-2 py-1 text-xs rounded-full bg-gray-100">{{ $item['type'] }}</span>
                                <p class="font-medium mt-1">{{ $item['name'] }}</p>
                                <p class="text-sm text-gray-500">Qty: {{ $item['quantity'] }} × {{ $summary['currency'] }} {{ number_format($item['price'], 2) }}</p>
                            </div>
                            <p class="font-semibold">{{ $summary['currency'] }} {{ number_format($item['total'], 2) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No items attached.</p>
                    @endforelse
                </div>
            </div>

            <!-- Invoices & Payments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Invoices &amp; Payments</h2>
                @if ($booking->invoices->isNotEmpty())
                    <div class="mb-4">
                        <h3 class="text-sm font-medium text-gray-600 mb-2">Invoices</h3>
                        <div class="space-y-2">
                            @foreach ($booking->invoices as $inv)
                                <div class="flex justify-between items-center text-sm border rounded p-2">
                                    <div>
                                        <a href="{{ route('admin.finance.invoices.show', $inv) }}" class="font-medium text-indigo-600 hover:underline">#{{ $inv->invoice_number }}</a>
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $inv->status_badge }}">{{ ucfirst($inv->status) }}</span>
                                    </div>
                                    <span class="font-semibold">{{ $inv->currency }} {{ number_format((float) $inv->total_amount, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($booking->payments->isNotEmpty())
                    <div class="mb-4">
                        <h3 class="text-sm font-medium text-gray-600 mb-2">Payment History</h3>
                        <div class="space-y-2">
                            @foreach ($booking->payments as $payment)
                                <div class="flex justify-between items-center text-sm border rounded p-2">
                                    <div>
                                        <span class="font-medium">{{ $payment->payment_number }}</span>
                                        <span class="text-gray-500 ml-1">({{ strtoupper($payment->gateway) }})</span>
                                        <span class="ml-2 px-2 py-0.5 text-xs rounded-full {{ $payment->status_badge }}">{{ ucfirst($payment->status) }}</span>
                                    </div>
                                    <span class="font-semibold text-green-700">{{ $payment->currency }} {{ number_format((float) $payment->amount, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($accounts->isNotEmpty() && (float) $booking->due_amount > 0)
                    <form action="{{ route('admin.bookings.record-payment', $booking) }}" method="POST" class="border-t pt-4 mt-4 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                        @csrf
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Amount</label>
                            <input type="number" name="amount" step="0.01" min="0.01" max="{{ $booking->due_amount }}" value="{{ $booking->due_amount }}" required class="w-full rounded-md border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Account</label>
                            <select name="account_id" required class="w-full rounded-md border-gray-300 text-sm">
                                @foreach ($accounts as $account)
                                    <option value="{{ $account->id }}">{{ $account->name }} ({{ $account->currency }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-600 mb-1">Method</label>
                            <select name="gateway" required class="w-full rounded-md border-gray-300 text-sm">
                                <option value="manual">Manual</option>
                                <option value="cash">Cash</option>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="esewa">eSewa</option>
                                <option value="khalti">Khalti</option>
                                <option value="stripe">Stripe</option>
                            </select>
                        </div>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded-md text-sm hover:bg-indigo-700">Record Payment</button>
                    </form>
                @endif
            </div>

            <!-- Linked Operational Tasks -->
            <div class="bg-white rounded-lg shadow p-6">
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold">Operational Tasks ({{ $booking->tasks->count() }})</h2>
                    <a href="{{ route('admin.tasks.create') }}" class="text-sm text-indigo-600 hover:underline">+ New Task</a>
                </div>
                <div class="space-y-2">
                    @forelse ($booking->tasks as $task)
                        <div class="flex justify-between items-center text-sm border rounded p-2">
                            <a href="{{ route('admin.tasks.show', $task) }}" class="font-medium text-gray-800 hover:text-indigo-600">{{ $task->title }}</a>
                            <span class="px-2 py-0.5 text-xs rounded-full {{ $task->status_badge }}">{{ ucfirst(str_replace('_', ' ', $task->status)) }}</span>
                        </div>
                    @empty
                        <p class="text-sm text-gray-500">No tasks linked yet. Confirming a booking auto-creates operational tasks.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Payment Summary</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Subtotal:</span>
                        <span>{{ $summary['currency'] }} {{ number_format($summary['subtotal'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Tax:</span>
                        <span>{{ $summary['currency'] }} {{ number_format($summary['tax'], 2) }}</span>
                    </div>
                    @if ($summary['discount'] > 0)
                        <div class="flex justify-between text-green-700">
                            <span>Discount:</span>
                            <span>-{{ $summary['currency'] }} {{ number_format($summary['discount'], 2) }}</span>
                        </div>
                    @endif
                    <div class="flex justify-between border-t pt-2 font-semibold text-base">
                        <span>Total:</span>
                        <span class="text-indigo-600">{{ $summary['currency'] }} {{ number_format($summary['total'], 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Paid:</span>
                        <span class="text-green-600">{{ $summary['currency'] }} {{ number_format((float) $booking->paid_amount, 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Due:</span>
                        <span class="text-red-600 font-semibold">{{ $summary['currency'] }} {{ number_format((float) $booking->due_amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Travel Dates</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Start:</span>
                        <span class="font-medium">{{ optional($booking->travel_start_date)->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">End:</span>
                        <span class="font-medium">{{ optional($booking->travel_end_date)->format('M d, Y') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Duration:</span>
                        <span class="font-medium">{{ $booking->travel_start_date->diffInDays($booking->travel_end_date) }} days</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Booking Status</h2>
                <form action="{{ route('admin.bookings.update-status', $booking) }}" method="POST" id="statusForm">
                    @csrf
                    <select name="status" class="w-full rounded-md border-gray-300 mb-3"
                        onchange="document.getElementById('statusForm').submit()">
                        <option value="pending" @selected($booking->status === 'pending')>Pending</option>
                        <option value="confirmed" @selected($booking->status === 'confirmed')>Confirmed</option>
                        <option value="completed" @selected($booking->status === 'completed')>Completed</option>
                        <option value="cancelled" @selected($booking->status === 'cancelled')>Cancelled</option>
                        <option value="refunded" @selected($booking->status === 'refunded')>Refunded</option>
                    </select>
                </form>
                <div class="mt-2 text-xs text-gray-500 space-y-1">
                    @if ($booking->confirmed_at)
                        <p>Confirmed: {{ $booking->confirmed_at->format('M d, Y H:i') }}</p>
                    @endif
                    @if ($booking->cancelled_at)
                        <p>Cancelled: {{ $booking->cancelled_at->format('M d, Y H:i') }}</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-3">Activity Timeline</h2>
                <div class="space-y-3 text-sm">
                    @forelse ($booking->activities->take(10) as $activity)
                        <div class="border-l-2 border-indigo-400 pl-3">
                            <p class="font-medium text-gray-800">{{ $activity->title }}</p>
                            @if ($activity->description)
                                <p class="text-xs text-gray-600">{{ $activity->description }}</p>
                            @endif
                            <p class="text-xs text-gray-400">{{ $activity->performed_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-gray-500">No activity recorded yet.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
