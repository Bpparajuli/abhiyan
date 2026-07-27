@extends('layouts.admin')

@section('content')
    <div class="mb-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">User Profile</h1>
                <p class="text-gray-600">View detailed information about {{ $user->name }}</p>
            </div>
            <div class="space-x-2">
                <a href="{{ route('admin.users.edit', $user) }}"
                    class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">
                    Edit User
                </a>
                @if (in_array($user->role, ['editor', 'staff']))
                    <a href="{{ route('admin.staff-config.edit', $user) }}"
                        class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700">
                        Configure Permissions
                    </a>
                @endif
                <a href="{{ route('admin.users.index') }}"
                    class="bg-gray-600 text-white px-4 py-2 rounded-lg hover:bg-gray-700">
                    Back to Users
                </a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <!-- Profile Sidebar -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow p-6 text-center">
                <div
                    class="w-24 h-24 rounded-full bg-gradient-to-r from-indigo-500 to-purple-600 mx-auto flex items-center justify-center text-white text-3xl font-bold">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h2 class="text-xl font-bold mt-4">{{ $user->name }}</h2>
                <p class="text-gray-500 capitalize">{{ str_replace('_', ' ', $user->role) }}</p>
                <div class="mt-4">
                    <span class="px-3 py-1 text-xs rounded-full {{ $user->status_badge }}">
                        {{ ucfirst($user->status) }}
                    </span>
                </div>

                <div class="mt-6 text-left space-y-3">
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        <span>{{ $user->email }}</span>
                    </div>
                    @if ($user->phone)
                        <div class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span>{{ $user->phone }}</span>
                        </div>
                    @endif
                    <div class="flex items-center text-gray-600">
                        <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3M12 2a10 10 0 1010 10A10 10 0 0012 2z" />
                        </svg>
                        <span>Joined {{ $user->created_at->format('M d, Y') }}</span>
                    </div>
                    @if ($user->last_login_at)
                        <div class="flex items-center text-gray-600">
                            <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1" />
                            </svg>
                            <span>Last login: {{ $user->last_login_at->diffForHumans() }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Staff Configuration Summary (for editors/staff) -->
            @if ($staffConfig)
                <div class="bg-white rounded-lg shadow p-6 mt-6">
                    <h3 class="font-semibold text-gray-900 mb-4">Permission Summary</h3>
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-gray-500">Module Access</p>
                            <div class="flex flex-wrap gap-1 mt-1">
                                @foreach ($staffConfig->module_access ?? [] as $module)
                                    <span
                                        class="px-2 py-0.5 bg-gray-100 rounded-full text-xs">{{ ucfirst($module) }}</span>
                                @endforeach
                            </div>
                        </div>
                        <div>
                            <p class="text-gray-500">Packages</p>
                            <p class="font-medium">{{ str_replace('_', ' ', $staffConfig->packages_permission ?? 'none') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500">Hotels</p>
                            <p class="font-medium">{{ str_replace('_', ' ', $staffConfig->hotels_permission ?? 'none') }}
                            </p>
                        </div>
                        <div>
                            <p class="text-gray-500">Bookings</p>
                            <p class="font-medium">{{ str_replace('_', ' ', $staffConfig->bookings_permission ?? 'none') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Main Content -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="text-sm text-gray-500">Total Tasks</div>
                    <div class="text-2xl font-bold text-indigo-600">{{ $stats['total_tasks'] }}</div>
                </div>
                <div class="bg-green-50 rounded-lg shadow p-4">
                    <div class="text-sm text-green-600">Completed Tasks</div>
                    <div class="text-2xl font-bold text-green-700">{{ $stats['completed_tasks'] }}</div>
                </div>
                <div class="bg-yellow-50 rounded-lg shadow p-4">
                    <div class="text-sm text-yellow-600">Pending Tasks</div>
                    <div class="text-2xl font-bold text-yellow-700">{{ $stats['pending_tasks'] }}</div>
                </div>
                <div class="bg-blue-50 rounded-lg shadow p-4">
                    <div class="text-sm text-blue-600">Total Bookings</div>
                    <div class="text-2xl font-bold text-blue-700">{{ $stats['total_bookings'] }}</div>
                </div>
            </div>

            <!-- Recent Tasks -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold">Recent Tasks</h3>
                </div>
                <div class="divide-y">
                    @forelse($stats['recent_tasks'] as $task)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex justify-between items-start">
                                <div>
                                    <div class="flex items-center space-x-2">
                                        <span
                                            class="px-2 py-1 text-xs rounded-full {{ $task->priority_badge }}">{{ ucfirst($task->priority) }}</span>
                                        <span class="text-xs text-gray-500">Due:
                                            {{ $task->due_date->format('M d, Y') }}</span>
                                    </div>
                                    <h4 class="font-medium mt-1">{{ $task->title }}</h4>
                                    <p class="text-sm text-gray-500">{{ Str::limit($task->description, 80) }}</p>
                                </div>
                                <span
                                    class="px-2 py-1 text-xs rounded-full {{ $task->status_badge }}">{{ str_replace('_', ' ', $task->status) }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-500">No tasks found.</div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="bg-white rounded-lg shadow">
                <div class="px-6 py-4 border-b">
                    <h3 class="text-lg font-semibold">Recent Activity</h3>
                </div>
                <div class="divide-y">
                    @forelse($stats['recent_activity'] as $activity)
                        <div class="p-4 hover:bg-gray-50">
                            <div class="flex items-start">
                                <div class="bg-{{ $activity['color'] }}-100 rounded-full p-2 mr-3">
                                    <svg class="w-4 h-4 text-{{ $activity['color'] }}-600" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="{{ $activity['icon'] }}" />
                                    </svg>
                                </div>
                                <div class="flex-1">
                                    <p class="text-gray-800">{{ $activity['description'] }}</p>
                                    <p class="text-xs text-gray-400 mt-1">{{ $activity['date']->diffForHumans() }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-500">No recent activity.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection
