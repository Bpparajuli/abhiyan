@extends('layouts.admin')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Kanban Board</h1>
        <a href="{{ route('admin.tasks.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
            + Create Task
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Pending Column -->
        <div class="bg-gray-100 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-yellow-700">Pending</h3>
                <span
                    class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full text-xs">{{ count($kanbanTasks['pending']) }}</span>
            </div>
            <div class="space-y-3 min-h-[400px]" data-status="pending">
                @foreach ($kanbanTasks['pending'] as $task)
                    <div class="bg-white rounded-lg shadow p-3 cursor-move task-card" data-task-id="{{ $task->id }}">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                            <span class="text-xs text-gray-400">{{ $task->due_date->format('M d') }}</span>
                        </div>
                        <h4 class="font-medium mt-2">{{ $task->title }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($task->description, 80) }}</p>
                        <div class="mt-2 flex justify-between items-center">
                            <div class="flex -space-x-2">
                                @foreach ($task->assignments as $assignment)
                                    <span class="w-6 h-6 rounded-full bg-gray-300 flex items-center justify-center text-xs">
                                        {{ substr($assignment->user->name, 0, 1) }}
                                    </span>
                                @endforeach
                            </div>
                            <a href="{{ route('admin.tasks.show', $task) }}"
                                class="text-blue-600 text-xs hover:text-blue-800">View</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- In Progress Column -->
        <div class="bg-gray-100 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-blue-700">In Progress</h3>
                <span
                    class="bg-blue-200 text-blue-800 px-2 py-1 rounded-full text-xs">{{ count($kanbanTasks['in_progress']) }}</span>
            </div>
            <div class="space-y-3 min-h-[400px]" data-status="in_progress">
                @foreach ($kanbanTasks['in_progress'] as $task)
                    <div class="bg-white rounded-lg shadow p-3 cursor-move task-card" data-task-id="{{ $task->id }}">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                            <span class="text-xs text-gray-400">{{ $task->due_date->format('M d') }}</span>
                        </div>
                        <h4 class="font-medium mt-2">{{ $task->title }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($task->description, 80) }}</p>
                        <div class="mt-2 flex justify-between items-center">
                            <div class="flex -space-x-2">
                                @foreach ($task->assignments as $assignment)
                                    <span class="w-6 h-6 rounded-full bg-gray-300 flex items-center justify-center text-xs">
                                        {{ substr($assignment->user->name, 0, 1) }}
                                    </span>
                                @endforeach
                            </div>
                            <a href="{{ route('admin.tasks.show', $task) }}"
                                class="text-blue-600 text-xs hover:text-blue-800">View</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Review Column -->
        <div class="bg-gray-100 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-purple-700">Review</h3>
                <span
                    class="bg-purple-200 text-purple-800 px-2 py-1 rounded-full text-xs">{{ count($kanbanTasks['review']) }}</span>
            </div>
            <div class="space-y-3 min-h-[400px]" data-status="review">
                @foreach ($kanbanTasks['review'] as $task)
                    <div class="bg-white rounded-lg shadow p-3 cursor-move task-card" data-task-id="{{ $task->id }}">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                            <span class="text-xs text-gray-400">{{ $task->due_date->format('M d') }}</span>
                        </div>
                        <h4 class="font-medium mt-2">{{ $task->title }}</h4>
                        <p class="text-xs text-gray-500 mt-1">{{ Str::limit($task->description, 80) }}</p>
                        <div class="mt-2 flex justify-between items-center">
                            <div class="flex -space-x-2">
                                @foreach ($task->assignments as $assignment)
                                    <span class="w-6 h-6 rounded-full bg-gray-300 flex items-center justify-center text-xs">
                                        {{ substr($assignment->user->name, 0, 1) }}
                                    </span>
                                @endforeach
                            </div>
                            <a href="{{ route('admin.tasks.show', $task) }}"
                                class="text-blue-600 text-xs hover:text-blue-800">View</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Completed Column -->
        <div class="bg-gray-100 rounded-lg p-4">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-green-700">Completed</h3>
                <span
                    class="bg-green-200 text-green-800 px-2 py-1 rounded-full text-xs">{{ count($kanbanTasks['completed']) }}</span>
            </div>
            <div class="space-y-3 min-h-[400px]" data-status="completed">
                @foreach ($kanbanTasks['completed'] as $task)
                    <div class="bg-white rounded-lg shadow p-3 cursor-move task-card opacity-75"
                        data-task-id="{{ $task->id }}">
                        <div class="flex justify-between items-start">
                            <span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                            <span class="text-xs text-gray-400">{{ $task->due_date->format('M d') }}</span>
                        </div>
                        <h4 class="font-medium mt-2 line-through">{{ $task->title }}</h4>
                        <div class="mt-2 flex justify-between items-center">
                            <a href="{{ route('admin.tasks.show', $task) }}"
                                class="text-blue-600 text-xs hover:text-blue-800">View</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.querySelectorAll('.space-y-3').forEach(column => {
            new Sortable(column, {
                group: {
                    name: 'tasks',
                    pull: true,
                    revertClone: false,
                },
                animation: 150,
                onEnd: function(evt) {
                    const taskId = evt.item.dataset.taskId;
                    const newStatus = evt.to.dataset.status;

                    fetch(`/admin/tasks/${taskId}/update-status`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                // Update badge colors
                                const statusColors = {
                                    'pending': 'bg-yellow-100',
                                    'in_progress': 'bg-blue-100',
                                    'review': 'bg-purple-100',
                                    'completed': 'bg-green-100'
                                };
                                evt.item.classList.remove('opacity-75');
                                if (newStatus === 'completed') {
                                    evt.item.classList.add('opacity-75');
                                    evt.item.querySelector('h4').classList.add('line-through');
                                } else {
                                    evt.item.querySelector('h4')?.classList.remove('line-through');
                                }
                            }
                        });
                }
            });
        });
    </script>
@endsection
