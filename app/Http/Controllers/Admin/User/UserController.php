<?php

namespace App\Http\Controllers\Admin\User;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Crm\Task;
use App\Models\Booking\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $users = User::withTrashed()->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,editor,staff',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully.');
    }

    // ========== NEW SHOW METHOD (Profile View) ==========
    public function show(User $user)
    {
        // Get user statistics
        $stats = [
            'total_tasks' => Task::assignedTo($user->id)->count(),
            'completed_tasks' => Task::assignedTo($user->id)->where('status', 'completed')->count(),
            'pending_tasks' => Task::assignedTo($user->id)->whereIn('status', ['pending', 'in_progress', 'review'])->count(),
            'total_bookings' => Booking::where('created_by', $user->id)->count(),
            'recent_tasks' => Task::assignedTo($user->id)
                ->with(['creator', 'booking'])
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get(),
            'recent_activity' => $this->getRecentActivity($user),
        ];

        // Get staff configuration if user is editor or staff
        $staffConfig = null;
        if (in_array($user->role, ['editor', 'staff'])) {
            $staffConfig = $user->staffConfig;
        }

        return view('admin.users.show', compact('user', 'stats', 'staffConfig'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:super_admin,admin,editor,staff',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive,suspended',
            'password' => 'nullable|min:8|confirmed',
        ]);

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'phone' => $validated['phone'] ?? null,
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User moved to trash.');
    }

    public function restore($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        return redirect()->route('admin.users.index')
            ->with('success', 'User restored successfully.');
    }

    public function forceDelete($id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->forceDelete();
        return redirect()->route('admin.users.index')
            ->with('success', 'User permanently deleted.');
    }

    // Helper method to get recent activity
    private function getRecentActivity($user)
    {
        $activities = [];

        // Get recent tasks created by user
        $recentTasks = Task::where('created_by', $user->id)
            ->latest()
            ->limit(3)
            ->get();
        foreach ($recentTasks as $task) {
            $activities[] = [
                'type' => 'task_created',
                'description' => "Created task: {$task->title}",
                'date' => $task->created_at,
                'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
                'color' => 'blue'
            ];
        }

        // Get recent bookings created by user
        $recentBookings = Booking::where('created_by', $user->id)
            ->latest()
            ->limit(3)
            ->get();
        foreach ($recentBookings as $booking) {
            $activities[] = [
                'type' => 'booking_created',
                'description' => "Created booking #{$booking->booking_number} for {$booking->customer_name}",
                'date' => $booking->created_at,
                'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                'color' => 'green'
            ];
        }

        // Sort by date
        $activities = collect($activities)->sortByDesc('date')->take(10);

        return $activities;
    }
}
