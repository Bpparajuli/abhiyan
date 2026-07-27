@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Task: {{ $task->title }}</h1>
    </div>

    <form method="POST" action="{{ route('admin.tasks.update', $task) }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Task Title *</label>
                            <input type="text" name="title" required value="{{ old('title', $task->title) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Description</label>
                            <textarea name="description" rows="5" class="mt-1 block w-full rounded-md border-gray-300">{{ old('description', $task->description) }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status</label>
                            <select name="status" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="pending" @selected(old('status', $task->status) == 'pending')>Pending</option>
                                <option value="in_progress" @selected(old('status', $task->status) == 'in_progress')>In Progress</option>
                                <option value="review" @selected(old('status', $task->status) == 'review')>Review</option>
                                <option value="completed" @selected(old('status', $task->status) == 'completed')>Completed</option>
                                <option value="cancelled" @selected(old('status', $task->status) == 'cancelled')>Cancelled</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Related Booking (Optional)</label>
                            <select name="booking_id" class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="">None</option>
                                @foreach ($bookings as $booking)
                                    <option value="{{ $booking->id }}" @selected(old('booking_id', $task->booking_id) == $booking->id)>
                                        #{{ $booking->booking_number }} - {{ $booking->customer_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-lg font-semibold mb-4">Task Settings</h2>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Priority *</label>
                            <select name="priority" required class="mt-1 block w-full rounded-md border-gray-300">
                                <option value="low" @selected(old('priority', $task->priority) == 'low')>Low</option>
                                <option value="medium" @selected(old('priority', $task->priority) == 'medium')>Medium</option>
                                <option value="high" @selected(old('priority', $task->priority) == 'high')>High</option>
                                <option value="urgent" @selected(old('priority', $task->priority) == 'urgent')>Urgent</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Due Date *</label>
                            <input type="date" name="due_date" required
                                value="{{ old('due_date', $task->due_date->format('Y-m-d')) }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Due Time (Optional)</label>
                            <input type="time" name="due_time"
                                value="{{ old('due_time', $task->due_time ? $task->due_time->format('H:i') : '') }}"
                                class="mt-1 block w-full rounded-md border-gray-300">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Assign To *</label>
                            <select name="assigned_to[]" multiple required
                                class="mt-1 block w-full rounded-md border-gray-300" size="5">
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected(in_array($user->id, old('assigned_to', $assignedUserIds)))>
                                        {{ $user->name }} ({{ ucfirst($user->role) }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
            <a href="{{ route('admin.tasks.index') }}"
                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">Update
                Task</button>
        </div>
    </form>
@endsection
