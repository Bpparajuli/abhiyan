@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Staff Performance Report</h1>
    </div>

    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Staff Member</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tasks Assigned</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tasks Completed</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Completion Rate</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Avg. Completion Time</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach ($staffPerformance as $staff)
                    <tr>
                        <td class="px-6 py-4 font-medium">{{ $staff['name'] }}</td>
                        <td class="px-6 py-4 capitalize">{{ $staff['role'] }}</td>
                        <td class="px-6 py-4 text-right">{{ $staff['total_tasks'] }}</td>
                        <td class="px-6 py-4 text-right text-green-600">{{ $staff['completed_tasks'] }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                <div class="w-24 bg-gray-200 rounded-full h-2">
                                    <div class="bg-green-600 h-2 rounded-full"
                                        style="width: {{ $staff['completion_rate'] }}%"></div>
                                </div>
                                <span>{{ $staff['completion_rate'] }}%</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">{{ $staff['avg_completion_time'] ?? 'N/A' }}</td>
                    </tr>
                @endforeach
            </tbody>
    </div>
    </div>
@endsection
