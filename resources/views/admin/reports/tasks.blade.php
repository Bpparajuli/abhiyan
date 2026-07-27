@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Task Report</h1>
    </div>

    <!-- Summary Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Total Tasks</div>
            <div class="text-2xl font-bold">{{ $summary['total_tasks'] }}</div>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4">
            <div class="text-sm text-green-600">Completed</div>
            <div class="text-2xl font-bold text-green-700">{{ $summary['completed_tasks'] }}</div>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4">
            <div class="text-sm text-yellow-600">Pending</div>
            <div class="text-2xl font-bold text-yellow-700">{{ $summary['pending_tasks'] }}</div>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4">
            <div class="text-sm text-red-600">Overdue</div>
            <div class="text-2xl font-bold text-red-700">{{ $summary['overdue_tasks'] }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4">
            <div class="text-sm text-blue-600">Completion Rate</div>
            <div class="text-2xl font-bold text-blue-700">{{ $summary['completion_rate'] }}%</div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <!-- Tasks by Priority -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Tasks by Priority</h3>
            <canvas id="priorityChart" height="200"></canvas>
        </div>

        <!-- Staff Performance -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4">Staff Performance</h3>
            <div class="space-y-4">
                @foreach ($staffPerformance as $staff)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span>{{ $staff['name'] }}</span>
                            <span>{{ $staff['completed_tasks'] }}/{{ $staff['total_tasks'] }} tasks</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-600 h-2 rounded-full" style="width: {{ $staff['completion_rate'] }}%">
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <div>
                <select name="status" class="w-full rounded-md border-gray-300">
                    <option value="">All Status</option>
                    <option value="pending" @selected(request('status') == 'pending')>Pending</option>
                    <option value="in_progress" @selected(request('status') == 'in_progress')>In Progress</option>
                    <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                </select>
            </div>
            <div>
                <select name="priority" class="w-full rounded-md border-gray-300">
                    <option value="">All Priority</option>
                    <option value="low" @selected(request('priority') == 'low')>Low</option>
                    <option value="medium" @selected(request('priority') == 'medium')>Medium</option>
                    <option value="high" @selected(request('priority') == 'high')>High</option>
                    <option value="urgent" @selected(request('priority') == 'urgent')>Urgent</option>
                </select>
            </div>
            <div>
                <select name="assigned_to" class="w-full rounded-md border-gray-300">
                    <option value="">All Assignees</option>
                    @foreach ($users as $user)
                        <option value="{{ $user->id }}" @selected(request('assigned_to') == $user->id)>{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                <a href="{{ route('admin.reports.tasks') }}"
                    class="flex-1 text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tasks Table -->
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($tasks as $task)
                    <tr>
                        <td class="px-6 py-4">{{ $task->title }}<br><span
                                class="text-xs text-gray-500">{{ Str::limit($task->description, 50) }}</span></td>
                        <td class="px-6 py-4"><span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            @foreach ($task->assignments as $assignment)
                                <span
                                    class="inline-block px-2 py-1 text-xs bg-gray-100 rounded-full mr-1">{{ $assignment->user->name }}</span>
                            @endforeach
                        </td>
                        <td class="px-6 py-4 {{ $task->is_overdue ? 'text-red-600 font-bold' : '' }}">
                            {{ $task->due_date->format('M d, Y') }}</td>
                        <td class="px-6 py-4"><span
                                class="px-2 py-1 text-xs rounded-full {{ $task->status_badge }}">{{ str_replace('_', ' ', $task->status) }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    <div class="px-6 py-3 border-t">{{ $tasks->links() }}</div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('priorityChart'), {
            type: 'doughnut',
            data: {
                labels: ['Low', 'Medium', 'High', 'Urgent'],
                datasets: [{
                    data: [{{ $tasksByPriority['low'] }}, {{ $tasksByPriority['medium'] }},
                        {{ $tasksByPriority['high'] }}, {{ $tasksByPriority['urgent'] }}
                    ],
                    backgroundColor: ['#10b981', '#3b82f6', '#f59e0b', '#ef4444']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    </script>
@endsection
