@extends('layouts.staff')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <h1 class="text-2xl font-bold text-gray-900">{{ $task->title }}</h1>
            <div class="space-x-2">
                <form action="{{ route('staff.tasks.update-status', $task) }}" method="POST" class="inline">
                    @csrf
                    <select name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 text-sm">
                        <option value="pending" @selected($task->status == 'pending')>Pending</option>
                        <option value="in_progress" @selected($task->status == 'in_progress')>In Progress</option>
                        <option value="review" @selected($task->status == 'review')>Review</option>
                        <option value="completed" @selected($task->status == 'completed')>Completed</option>
                        <option value="cancelled" @selected($task->status == 'cancelled')>Cancelled</option>
                    </select>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Task Details</h2>
                <p class="text-gray-700">{{ $task->description ?? 'No description provided.' }}</p>

                @if ($task->booking)
                    <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                        <p class="text-sm text-gray-500">Related Booking</p>
                        <a href="{{ route('staff.bookings.show', $task->booking) }}"
                            class="text-indigo-600 hover:text-indigo-800">
                            #{{ $task->booking->booking_number }} - {{ $task->booking->customer_name }}
                        </a>
                    </div>
                @endif
            </div>

            <!-- Comments -->
            <div class="bg-white rounded-lg shadow p-6">
                <h2 class="text-lg font-semibold mb-4">Comments</h2>

                <form method="POST" action="{{ route('staff.tasks.add-comment', $task) }}" class="mb-6">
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
                        <dt class="text-gray-500">Priority:</dt>
                        <dd><span
                                class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }} capitalize">{{ $task->priority }}</span>
                        </dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Due Date:</dt>
                        <dd class="{{ $task->is_overdue ? 'text-red-600 font-bold' : '' }}">
                            {{ $task->due_date->format('M d, Y') }}</dd>
                    </div>
                    @if ($task->due_time)
                        <div class="flex justify-between">
                            <dt class="text-gray-500">Due Time:</dt>
                            <dd>{{ $task->due_time->format('h:i A') }}</dd>
                        </div>
                    @endif
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Created By:</dt>
                        <dd>{{ $task->creator->name }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
