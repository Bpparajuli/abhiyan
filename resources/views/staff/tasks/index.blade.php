@extends('layouts.staff')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">My Tasks</h1>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg shadow p-4">
            <div class="text-sm text-gray-500">Total</div>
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
        <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <select name="status" class="w-full rounded-md border-gray-300">
                    <option value="">All Status</option>
                    <option value="pending" @selected(request('status') == 'pending')>Pending</option>
                    <option value="in_progress" @selected(request('status') == 'in_progress')>In Progress</option>
                    <option value="review" @selected(request('status') == 'review')>Review</option>
                    <option value="completed" @selected(request('status') == 'completed')>Completed</option>
                </select>
            </div>
            <div>
                <button type="submit"
                    class="w-full bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Filter</button>
            </div>
            <div>
                <a href="{{ route('staff.tasks.index') }}"
                    class="w-full block text-center px-4 py-2 border border-gray-300 rounded-md hover:bg-gray-50">Reset</a>
            </div>
        </form>
    </div>

    <!-- Tasks List -->
    <div class="space-y-4">
        @forelse($tasks as $task)
            <div class="bg-white rounded-lg shadow p-4 {{ $task->is_overdue ? 'border-l-4 border-red-500' : '' }}">
                <div class="flex justify-between items-start">
                    <div class="flex-1">
                        <div class="flex items-center space-x-2 mb-2">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->status_badge }} capitalize">{{ str_replace('_', ' ', $task->status) }}</span>
                        </div>
                        <h3 class="font-semibold text-lg">{{ $task->title }}</h3>
                        <p class="text-gray-600 text-sm mt-1">{{ Str::limit($task->description, 120) }}</p>
                        <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                            <span>📅 Due: {{ $task->due_date->format('M d, Y') }}</span>
                            @if ($task->due_time)
                                <span>⏰ {{ $task->due_time->format('h:i A') }}</span>
                            @endif
                        </div>
                    </div>
                    <div class="ml-4">
                        <a href="{{ route('staff.tasks.show', $task) }}"
                            class="bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700 text-sm">
                            View & Update
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-lg shadow p-12 text-center text-gray-500">
                No tasks assigned to you. Great job!
            </div>
        @endforelse
    </div>

    <div class="mt-6">{{ $tasks->links() }}</div>
@endsection
