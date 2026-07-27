@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Booking Report</h1>
        <a href="{{ route('admin.reports.bookings.export', request()->query()) }}"
            class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
            Export CSV
        </a>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Total Bookings</div>
            <div class="text-2xl font-bold">{{ $summary['total_bookings'] }}</div>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4">
            <div class="text-sm text-green-600">Total Revenue</div>
            <div class="text-2xl font-bold text-green-700">${{ number_format($summary['total_revenue'], 2) }}</div>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4">
            <div class="text-sm text-yellow-600">Pending</div>
            <div class="text-2xl font-bold text-yellow-700">{{ $summary['pending_bookings'] }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4">
            <div class="text-sm text-blue-600">Completed</div>
            <div class="text-2xl font-bold text-blue-700">{{ $summary['completed_bookings'] }}</div>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4">
            <div class="text-sm text-red-600">Cancelled</div>
            <div class="text-2xl font-bold text-red-700">{{ $summary['cancelled_bookings'] }}</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Monthly Trend Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Monthly Booking Trend</h3>
            <canvas id="trendChart" height="250"></canvas>
        </div>

        <!-- Popular Packages -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Most Booked Packages</h3>
            <div class="space-y-3">
                @foreach ($popularPackages as $name => $count)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>{{ $name }}</span>
                            <span>{{ $count }} bookings</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-indigo-600 h-2 rounded-full"
                                style="width: {{ min(100, ($count / max($popularPackages->first(), 1)) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <select name="status" class="w-full rounded-md border-gray-300">
                    <option value="">All Status</option>
                    <option value="pending" @selected(request('status') == 'pending')>Pending</option>
                    <option value="confirmed" @selected(request('status') == 'confirmed')>Confirmed</option>
                    <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') == 'cancelled')>Cancelled</option>
                </select>
            </div>
            <div>
                <input type="date" name="date_from" value="{{ request('date_from') }}"
                    class="w-full rounded-md border-gray-300" placeholder="From">
            </div>
            <div>
                <input type="date" name="date_to" value="{{ request('date_to') }}"
                    class="w-full rounded-md border-gray-300" placeholder="To">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                <a href="{{ route('admin.reports.bookings') }}"
                    class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Bookings Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking #</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($bookings as $booking)
                    <tr>
                        <td class="px-6 py-4 font-mono text-sm">{{ $booking->booking_number }}</td>
                        <td class="px-6 py-4">{{ $booking->customer_name }}<br><span
                                class="text-xs text-gray-500">{{ $booking->customer_email }}</span></td>
                        <td class="px-6 py-4 text-sm">{{ $booking->booking_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4 text-right font-semibold">${{ number_format($booking->total_amount, 2) }}</td>
                        <td class="px-6 py-4"><span
                                class="px-2 py-1 text-xs rounded-full {{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="px-6 py-3 border-t">{{ $bookings->links() }}</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const monthlyData = @json($monthlyTrend);
        new Chart(document.getElementById('trendChart'), {
            type: 'line',
            data: {
                labels: monthlyData.map(d => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct',
                    'Nov', 'Dec'
                ][d.month - 1]),
                datasets: [{
                    label: 'Bookings',
                    data: monthlyData.map(d => d.count),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    </script>
@endsection
