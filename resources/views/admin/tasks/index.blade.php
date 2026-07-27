@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Task Management</h1>
        <div class="space-x-3">
            <a href="{{ route('admin.tasks.kanban') }}" class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                Kanban Board
            </a>
            <a href="{{ route('admin.calendar.index') }}"
                class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Calendar View
            </a>
            <a href="{{ route('admin.tasks.create') }}"
                class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Create Task
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Total Tasks</div>
            <div class="text-2xl font-bold">{{ $stats['total'] }}</div>
        </div>
        <div class="bg-yellow-50 rounded-lg shadow p-4">
            <div class="text-sm text-yellow-600">Pending</div>
            <div class="text-2xl font-bold text-yellow-700">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-blue-50 rounded-lg shadow p-4">
            <div class="text-sm text-blue-600">In Progress</div>
            <div class="text-2xl font-bold text-blue-700">{{ $stats['in_progress'] }}</div>
        </div>
        <div class="bg-purple-50 rounded-lg shadow p-4">
            <div class="text-sm text-purple-600">Review</div>
            <div class="text-2xl font-bold text-purple-700">{{ $stats['review'] }}</div>
        </div>
        <div class="bg-green-50 rounded-lg shadow p-4">
            <div class="text-sm text-green-600">Completed</div>
            <div class="text-2xl font-bold text-green-700">{{ $stats['completed'] }}</div>
        </div>
        <div class="bg-red-50 rounded-lg shadow p-4">
            <div class="text-sm text-red-600">Overdue</div>
            <div class="text-2xl font-bold text-red-700">{{ $stats['overdue'] }}</div>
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
                    <option value="review" @selected(request('status') == 'review')>Review</option>
                    <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                    <option value="cancelled" @selected(request('status') == 'cancelled')>Cancelled</option>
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
            <div>
                <input type="text" name="search" placeholder="Search tasks..." value="{{ request('search') }}"
                    class="w-full rounded-md border-gray-300">
            </div>
            <div class="flex space-x-2">
                <button type="submit"
                    class="flex-1 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
                <a href="{{ route('admin.tasks.index') }}"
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
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Due Date</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($tasks as $task)
                    <tr class="{{ $task->is_overdue ? 'bg-red-50' : '' }}">
                        <td class="px-6 py-4">
                            <div class="font-medium text-gray-900">{{ $task->title }}</div>
                            <div class="text-sm text-gray-500">{{ Str::limit($task->description, 60) }}</div>
                            @if ($task->booking)
                                <div class="text-xs text-gray-400 mt-1">Booking: {{ $task->booking->booking_number }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">
                                {{ $task->priority }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <select class="status-select text-xs rounded-md border-gray-300"
                                data-task-id="{{ $task->id }}">
                                <option value="pending" @selected($task->status == 'pending')>Pending</option>
                                <option value="in_progress" @selected($task->status == 'in_progress')>In Progress</option>
                                <option value="review" @selected($task->status == 'review')>Review</option>
                                <option value="completed" @selected($task->status == 'completed')>Completed</option>
                                <option value="cancelled" @selected($task->status == 'cancelled')>Cancelled</option>
                            </select>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex -space-x-2">
                                @foreach ($task->assignments as $assignment)
                                    <span
                                        class="inline-flex items-center px-2 py-1 rounded-full text-xs bg-gray-100 text-gray-800">
                                        {{ $assignment->user->name }}
                                    </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="{{ $task->is_overdue ? 'text-red-600 font-bold' : 'text-gray-600' }}">
                                {{ $task->due_date->format('M d, Y') }}
                            </div>
                            @if ($task->due_time)
                                <div class="text-xs text-gray-400">{{ $task->due_time->format('h:i A') }}</div>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.tasks.show', $task) }}"
                                class="text-blue-600 hover:text-blue-900 mr-3">View</a>
                            <a href="{{ route('admin.tasks.edit', $task) }}"
                                class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</a>
                            @if (!$task->trashed())
                                <form action="{{ route('admin.tasks.destroy', $task) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Delete this task?')">Delete</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                            No tasks found. Create your first task!
                        </td>
                    </tr>
                @endforelse
            </tbody>
    </div>
    </div>

    <div class="mt-4">{{ $tasks->links() }}</div>

    <script>
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const taskId = this.dataset.taskId;
                const status = this.value;

                fetch(`/admin/tasks/${taskId}/update-status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            status: status
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        }
                    });
            });
        });
    </script>
@endsection
