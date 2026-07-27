@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}!</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Total Revenue</p>
                    <p class="text-2xl font-bold text-green-600">${{ number_format($bookingStats['yearly_revenue'], 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">This year</p>
                </div>
                <div class="bg-green-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Total Bookings</p>
                    <p class="text-2xl font-bold text-indigo-600">{{ $bookingStats['total'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $bookingStats['confirmed'] }} confirmed</p>
                </div>
                <div class="bg-indigo-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Active Tasks</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $taskStats['pending'] + $taskStats['in_progress'] }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">{{ $taskStats['overdue'] }} overdue</p>
                </div>
                <div class="bg-yellow-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm text-gray-500">Team Members</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $userStats['total'] }}</p>
                    <p class="text-xs text-gray-400 mt-1">{{ $userStats['staff'] }} staff</p>
                </div>
                <div class="bg-purple-100 rounded-full p-3">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Revenue Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Monthly Revenue</h3>
            <canvas id="revenueChart" height="250"></canvas>
        </div>

        <!-- Task Trend Chart -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Task Completion Trend</h3>
            <canvas id="taskTrendChart" height="250"></canvas>
        </div>
    </div>

    <!-- Recent Data Row -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Bookings -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold">Recent Bookings</h3>
                <a href="{{ route('admin.bookings.index') }}" class="text-indigo-600 text-sm hover:text-indigo-800">View All
                    →</a>
            </div>
            <div class="divide-y">
                @foreach ($recentBookings as $booking)
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">{{ $booking->customer_name }}</p>
                                <p class="text-sm text-gray-500">{{ $booking->booking_number }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-semibold">${{ number_format($booking->total_amount, 2) }}</p>
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $booking->status_badge }}">{{ ucfirst($booking->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Recent Tasks -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold">Recent Tasks</h3>
                <a href="{{ route('admin.tasks.index') }}" class="text-indigo-600 text-sm hover:text-indigo-800">View All
                    →</a>
            </div>
            <div class="divide-y">
                @foreach ($recentTasks as $task)
                    <div class="px-6 py-4 hover:bg-gray-50">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">{{ $task->title }}</p>
                                <p class="text-sm text-gray-500">Due: {{ $task->due_date->format('M d, Y') }}</p>
                            </div>
                            <div class="text-right">
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $task->status_badge }} ml-1">{{ str_replace('_', ' ', $task->status) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueData = @json($monthlyRevenue);
        new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: revenueData.map(d => d.month),
                datasets: [{
                    label: 'Revenue ($)',
                    data: revenueData.map(d => d.revenue),
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                },
                scales: {
                    y: {
                        ticks: {
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });

        // Task Trend Chart
        const taskCtx = document.getElementById('taskTrendChart').getContext('2d');
        const taskData = @json($taskTrend);
        new Chart(taskCtx, {
            type: 'bar',
            data: {
                labels: taskData.map(d => d.month),
                datasets: [{
                        label: 'Tasks Created',
                        data: taskData.map(d => d.created),
                        backgroundColor: 'rgba(59, 130, 246, 0.5)',
                        borderColor: '#3b82f6',
                        borderWidth: 1
                    },
                    {
                        label: 'Tasks Completed',
                        data: taskData.map(d => d.completed),
                        backgroundColor: 'rgba(16, 185, 129, 0.5)',
                        borderColor: '#10b981',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
