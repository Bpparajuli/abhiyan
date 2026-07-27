@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
            <div class="space-x-2">
                <a href="{{ route('admin.tasks.edit', $task) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Edit Task</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Task Details</h2>
                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500">Description</p>
                        <p class="text-gray-700">{{ $task->description ?? 'No description provided.' }}</p>
                    </div>
                    @if ($task->booking)
                        <div>
                            <p class="text-sm text-gray-500">Related Booking</p>
                            <a href="{{ route('admin.bookings.show', $task->booking) }}"
                                class="text-indigo-600 hover:text-indigo-800">
                                #{{ $task->booking->booking_number }} - {{ $task->booking->customer_name }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Comments Section -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Comments</h2>

                <form method="POST" action="{{ route('admin.tasks.add-comment', $task) }}" class="mb-6">
                    @csrf
                    <textarea name="comment" rows="3" required placeholder="Add a comment..."
                        class="w-full rounded-md border-gray-300"></textarea>
                    <button type="submit"
                        class="mt-2 bg-indigo-600 text-white px-4 py-2 rounded-md hover:bg-indigo-700">Post Comment</button>
                </form>

                <div class="space-y-4">
                    @foreach ($task->comments as $comment)
                        <div class="border-l-4 border-indigo-500 pl-4">
                            <div class="flex justify-between items-start">
                                <div>
                                    <span class="font-medium">{{ $comment->user->name }}</span>
                                    <span
                                        class="text-xs text-gray-500 ml-2">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <p class="text-gray-700 mt-1">{{ $comment->comment }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Task Information</h2>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status:</dt>
                        <dd><span
                                class="px-2 py-1 text-xs rounded-full {{ $task->status_badge }}">{{ ucfirst($task->status) }}</span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Priority:</dt>
                        <dd><span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Due Date:</dt>
                        <dd class="{{ $task->is_overdue ? 'text-red-600 font-bold' : '' }}">
                            {{ $task->due_date->format('M d, Y') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Created By:</dt>
                        <dd>{{ $task->creator->name }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Created:</dt>
                        <dd>{{ $task->created_at->diffForHumans() }}</dd>
                    </div>
                    @if ($task->completed_at)
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Completed:</dt>
                            <dd>{{ $task->completed_at->diffForHumans() }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Assigned To</h2>
                <div class="space-y-2">
                    @foreach ($task->assignments as $assignment)
                        <div class="flex justify-between items-center">
                            <span>{{ $assignment->user->name }}</span>
                            <span class="text-xs text-gray-500">{{ ucfirst($assignment->status) }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <script>
        // Auto-refresh status updates
        setInterval(function() {
            location.reload();
        }, 60000);
    </script>
@endsection
