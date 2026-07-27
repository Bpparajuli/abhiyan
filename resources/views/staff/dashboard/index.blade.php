@extends('layouts.staff')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Staff Dashboard</h1>
        <p class="text-gray-600">Welcome back, {{ auth()->user()->name }}! Here's your task overview.</p>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
        @foreach ($quickStats as $stat)
            <div class="bg-white rounded-lg shadow p-4 border-l-4 border-{{ $stat['color'] }}-500">
                <div class="flex justify-between items-start">
                    <div>
                        <p class="text-sm text-gray-500">{{ $stat['label'] }}</p>
                        <p class="text-2xl font-bold text-{{ $stat['color'] }}-600">{{ $stat['value'] }}</p>
                    </div>
                    <div class="bg-{{ $stat['color'] }}-100 rounded-full p-2">
                        <svg class="w-5 h-5 text-{{ $stat['color'] }}-600" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $stat['icon'] }}" />
                        </svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Completion Rate & Priority Chart Row -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Completion Rate -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Task Completion Rate</h3>
            <div class="relative pt-4">
                <div class="flex justify-center">
                    <div class="relative w-32 h-32">
                        <svg class="w-32 h-32 transform -rotate-90">
                            <circle cx="64" cy="64" r="56" stroke="#e5e7eb" stroke-width="12"
                                fill="none" />
                            <circle cx="64" cy="64" r="56" stroke="#10b981" stroke-width="12" fill="none"
                                stroke-dasharray="351.86"
                                stroke-dashoffset="{{ 351.86 - (351.86 * $stats['completion_rate']) / 100 }}"
                                class="transition-all duration-500" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center">
                            <span class="text-2xl font-bold text-green-600">{{ $stats['completion_rate'] }}%</span>
                        </div>
                    </div>
                </div>
                <p class="text-center text-gray-500 mt-2">{{ $stats['completed'] }} of {{ $stats['total'] }} tasks
                    completed</p>
            </div>
        </div>

        <!-- Priority Distribution -->
        <div class="bg-white rounded-lg shadow p-6 lg:col-span-2">
            <h3 class="text-lg font-semibold mb-4">Tasks by Priority</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-red-600 font-medium">Urgent</span>
                        <span>{{ $tasksByPriority['urgent'] }} tasks</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-red-600 h-2 rounded-full"
                            style="width: {{ $stats['total'] > 0 ? ($tasksByPriority['urgent'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-orange-600 font-medium">High</span>
                        <span>{{ $tasksByPriority['high'] }} tasks</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-orange-600 h-2 rounded-full"
                            style="width: {{ $stats['total'] > 0 ? ($tasksByPriority['high'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-blue-600 font-medium">Medium</span>
                        <span>{{ $tasksByPriority['medium'] }} tasks</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full"
                            style="width: {{ $stats['total'] > 0 ? ($tasksByPriority['medium'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-green-600 font-medium">Low</span>
                        <span>{{ $tasksByPriority['low'] }} tasks</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-600 h-2 rounded-full"
                            style="width: {{ $stats['total'] > 0 ? ($tasksByPriority['low'] / $stats['total']) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Weekly Trend Chart -->
    <div class="bg-white rounded-lg shadow p-6 mb-8">
        <h3 class="text-lg font-semibold mb-4">Weekly Task Activity</h3>
        <canvas id="weeklyTrendChart" height="200"></canvas>
    </div>

    <!-- Main Task Sections -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        <!-- Overdue Tasks (Most Critical) -->
        @if ($overdueTasks->count() > 0)
            <div class="bg-white rounded-lg shadow overflow-hidden border-l-4 border-red-500">
                <div class="px-6 py-4 bg-red-50 border-b border-red-200">
                    <h3 class="text-lg font-semibold text-red-700">⚠️ Overdue Tasks ({{ $overdueTasks->count() }})</h3>
                </div>
                <div class="divide-y">
                    @foreach ($overdueTasks as $task)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-2 mb-1">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                                        <span class="text-xs text-red-500">Due:
                                            {{ $task->due_date->format('M d, Y') }}</span>
                                    </div>
                                    <h4 class="font-medium text-gray-900">{{ $task->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ Str::limit($task->description, 80) }}</p>
                                </div>
                                <a href="{{ route('staff.tasks.show', $task) }}"
                                    class="ml-4 bg-red-600 text-white px-3 py-1 rounded text-sm hover:bg-red-700">View →</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Due Today Tasks -->
        <div class="bg-white rounded-lg shadow overflow-hidden border-l-4 border-yellow-500">
            <div class="px-6 py-4 bg-yellow-50 border-b border-yellow-200">
                <h3 class="text-lg font-semibold text-yellow-700">📅 Due Today ({{ $dueTodayTasks->count() }})</h3>
            </div>
            <div class="divide-y">
                @forelse($dueTodayTasks as $task)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                                    @if ($task->due_time)
                                        <span class="text-xs text-gray-500">⏰ {{ $task->due_time->format('h:i A') }}</span>
                                    @endif
                                </div>
                                <h4 class="font-medium text-gray-900">{{ $task->title }}</h4>
                                <p class="text-sm text-gray-500">{{ Str::limit($task->description, 80) }}</p>
                                @if ($task->booking)
                                    <p class="text-xs text-gray-400 mt-1">Booking: #{{ $task->booking->booking_number }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex flex-col space-y-2 ml-4">
                                <form action="{{ route('staff.tasks.update-status', $task) }}" method="POST">
                                    @csrf
                                    <select name="status" onchange="this.form.submit()"
                                        class="text-xs rounded-md border-gray-300">
                                        <option value="pending" @selected($task->status == 'pending')>Pending</option>
                                        <option value="in_progress" @selected($task->status == 'in_progress')>In Progress</option>
                                        <option value="review" @selected($task->status == 'review')>Review</option>
                                        <option value="completed" @selected($task->status == 'completed')>Completed</option>
                                    </select>
                                </form>
                                <a href="{{ route('staff.tasks.show', $task) }}"
                                    class="text-indigo-600 text-sm hover:text-indigo-800">View Details →</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        No tasks due today. Great job!
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Upcoming & Recent Tasks -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Upcoming Tasks (Next 7 days) -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b flex justify-between items-center">
                <h3 class="text-lg font-semibold">📋 Upcoming Tasks (Next 7 days)</h3>
                <a href="{{ route('staff.tasks.index') }}" class="text-indigo-600 text-sm hover:text-indigo-800">View All
                    →</a>
            </div>
            <div class="divide-y">
                @forelse($upcomingTasks as $task)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <div class="flex items-center space-x-2 mb-1">
                                    <span
                                        class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                                    <span class="text-xs text-gray-500">Due:
                                        {{ $task->due_date->format('M d, Y') }}</span>
                                </div>
                                <h4 class="font-medium text-gray-900">{{ $task->title }}</h4>
                                <p class="text-sm text-gray-500">{{ Str::limit($task->description, 80) }}</p>
                            </div>
                            <a href="{{ route('staff.tasks.show', $task) }}"
                                class="ml-4 text-indigo-600 text-sm hover:text-indigo-800">View →</a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        No upcoming tasks. Enjoy your free time!
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recently Completed -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b">
                <h3 class="text-lg font-semibold">✅ Recently Completed</h3>
            </div>
            <div class="divide-y">
                @forelse($recentCompletedTasks as $task)
                    <div class="p-4 hover:bg-gray-50">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-medium text-gray-900 line-through">{{ $task->title }}</h4>
                                <p class="text-xs text-gray-500">Completed {{ $task->completed_at->diffForHumans() }}</p>
                            </div>
                            <a href="{{ route('staff.tasks.show', $task) }}"
                                class="text-indigo-600 text-sm hover:text-indigo-800">View</a>
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-gray-500">
                        No completed tasks yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Notifications Section -->
    <div class="mt-8 bg-white rounded-lg shadow">
        <div class="px-6 py-4 border-b flex justify-between items-center">
            <h3 class="text-lg font-semibold">🔔 Recent Notifications</h3>
            @if ($unreadCount > 0)
                <button onclick="markAllRead()" class="text-indigo-600 text-sm hover:text-indigo-800">Mark all as
                    read</button>
            @endif
        </div>
        <div class="divide-y" id="notifications-list">
            @forelse($recentNotifications as $notification)
                <div class="p-4 hover:bg-gray-50 {{ !$notification->is_read ? 'bg-blue-50' : '' }}"
                    data-id="{{ $notification->id }}">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <div class="flex items-center space-x-2">
                                @if (!$notification->is_read)
                                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                                @endif
                                <h4 class="font-medium">{{ $notification->notification->title }}</h4>
                            </div>
                            <p class="text-sm text-gray-600 mt-1">{{ $notification->notification->message }}</p>
                            <p class="text-xs text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                        @if (!$notification->is_read)
                            <button onclick="markAsRead({{ $notification->id }})"
                                class="text-indigo-600 text-xs hover:text-indigo-800">Mark read</button>
                        @endif
                    </div>
                </div>
            @empty
                <div class="p-8 text-center text-gray-500">
                    No notifications yet.
                </div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Weekly Trend Chart
        const weeklyData = @json($weeklyTrend);
        new Chart(document.getElementById('weeklyTrendChart'), {
            type: 'line',
            data: {
                labels: weeklyData.map(d => d.day),
                datasets: [{
                        label: 'Tasks Created',
                        data: weeklyData.map(d => d.created),
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Tasks Completed',
                        data: weeklyData.map(d => d.completed),
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        fill: true,
                        tension: 0.4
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

        // Mark notification as read
        function markAsRead(id) {
            fetch(`/api/notifications/${id}/mark-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(() => {
                    location.reload();
                });
        }

        function markAllRead() {
            fetch('/api/notifications/mark-all-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(() => {
                    location.reload();
                });
        }

        // Auto-refresh every 60 seconds
        setInterval(function() {
            fetch('/api/notifications/unread-count')
                .then(response => response.json())
                .then(data => {
                    if (data.count > 0) {
                        // Optionally show a toast notification
                        console.log('New notifications: ' + data.count);
                    }
                });
        }, 60000);
    </script>
@endsection
