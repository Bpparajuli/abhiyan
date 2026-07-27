@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Task Assignments</h1>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Task</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Assigned To</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Accepted At</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($tasks as $task)
                    @foreach ($task->assignments as $assignment)
                        <tr>
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $task->title }}</div>
                                <div class="text-xs text-gray-500">Due: {{ $task->due_date->format('M d, Y') }}</div>
                            </td>
                            <td class="px-6 py-4">{{ $assignment->user->name }}</td>
                            <td class="px-6 py-4">
                                <span
                                    class="px-2 py-1 text-xs rounded-full 
                            @if ($assignment->status == 'assigned') bg-yellow-100 text-yellow-800
                            @elseif($assignment->status == 'accepted') bg-green-100 text-green-800
                            @elseif($assignment->status == 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                                    {{ ucfirst($assignment->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                {{ $assignment->accepted_at ? $assignment->accepted_at->diffForHumans() : '-' }}</td>
                            <td class="px-6 py-4 text-right">
                                @if ($assignment->status == 'rejected' && $assignment->rejection_reason)
                                    <span class="text-sm text-red-600 cursor-help"
                                        title="{{ $assignment->rejection_reason }}">ⓘ</span>
                                @endif
                                <form action="{{ route('admin.tasks.unassign', [$task, $assignment->user]) }}"
                                    method="POST" class="inline ml-2">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900"
                                        onclick="return confirm('Remove assignment?')">Unassign</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
    </div>
    <div class="px-6 py-3 border-t">{{ $tasks->links() }}</div>
    </div>
@endsection
