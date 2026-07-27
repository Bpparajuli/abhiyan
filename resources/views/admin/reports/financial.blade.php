@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Financial Report</h1>
    </div>

    <!-- Date Filter -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Start Date</label>
                <input type="date" name="start_date" value="{{ $startDate }}"
                    class="mt-1 block w-full rounded-md border-gray-300">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">End Date</label>
                <input type="date" name="end_date" value="{{ $endDate }}"
                    class="mt-1 block w-full rounded-md border-gray-300">
            </div>
            <div class="flex items-end">
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Generate
                    Report</button>
            </div>
            <div class="flex items-end">
                <a href="{{ route('admin.reports.financial') }}"
                    class="w-full text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-green-50 rounded-lg shadow p-4">
            <div class="text-sm text-green-600">Total Income</div>
            <div class="text-2xl font-bold text-green-700">${{ number_format($summary['total_income'], 2) }}</div>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4">
            <div class="text-sm text-red-600">Total Expense</div>
            <div class="text-2xl font-bold text-red-700">${{ number_format($summary['total_expense'], 2) }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4">
            <div class="text-sm text-blue-600">Net Profit</div>
            <div class="text-2xl font-bold text-blue-700">${{ number_format($summary['net_profit'], 2) }}</div>
        </div>
        <div class="bg-purple-50 rounded-lg shadow p-4">
            <div class="text-sm text-purple-600">Total Invoices</div>
            <div class="text-2xl font-bold text-purple-700">{{ $summary['total_invoices'] }}</div>
            <div class="text-xs">Paid: {{ $summary['paid_invoices'] }} | Unpaid: {{ $summary['unpaid_invoices'] }}</div>
        </div>
    </div>

    <!-- Chart Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Monthly Income vs Expense</h3>
            <canvas id="financialChart" height="300"></canvas>
        </div>
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Recent Transactions</h3>
            <div class="space-y-3">
                @forelse($recentTransactions as $transaction)
                    <div class="flex justify-between items-center border-b pb-2">
                        <div>
                            <p class="font-medium">{{ $transaction->description ?? ucfirst($transaction->category) }}</p>
                            <p class="text-xs text-gray-500">{{ $transaction->transaction_date->format('M d, Y') }}</p>
                        </div>
                        <div class="text-right">
                            <span
                                class="font-semibold {{ $transaction->type == 'income' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $transaction->type == 'income' ? '+' : '-' }}${{ number_format($transaction->amount, 2) }}
                            </span>
                            <p class="text-xs text-gray-500">{{ $transaction->account->name }}</p>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-gray-500 py-4">No recent transactions</div>
                @endforelse
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('financialChart').getContext('2d');
        const monthlyIncome = @json($monthlyIncome);
        const monthlyExpense = @json($monthlyExpense);

        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const incomeData = months.map((_, i) => monthlyIncome[i + 1] || 0);
        const expenseData = months.map((_, i) => monthlyExpense[i + 1] || 0);

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: months,
                datasets: [{
                        label: 'Income',
                        data: incomeData,
                        backgroundColor: 'rgba(34, 197, 94, 0.5)',
                        borderColor: 'rgb(34, 197, 94)',
                        borderWidth: 1
                    },
                    {
                        label: 'Expense',
                        data: expenseData,
                        backgroundColor: 'rgba(239, 68, 68, 0.5)',
                        borderColor: 'rgb(239, 68, 68)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
