<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use App\Models\Crm\UserNotification;
use App\Services\TaskService;
use App\Services\NotificationService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected $taskService;
    protected $notificationService;

    public function __construct(TaskService $taskService, NotificationService $notificationService)
    {
        $this->middleware('auth');
        $this->taskService = $taskService;
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $userId = auth()->id();

        // ========== TASK STATISTICS ==========
        $stats = [
            'total' => Task::assignedTo($userId)->count(),
            'pending' => Task::assignedTo($userId)->where('status', 'pending')->count(),
            'in_progress' => Task::assignedTo($userId)->where('status', 'in_progress')->count(),
            'review' => Task::assignedTo($userId)->where('status', 'review')->count(),
            'completed' => Task::assignedTo($userId)->where('status', 'completed')->count(),
            'overdue' => Task::assignedTo($userId)->whereDate('due_date', '<', now())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
            'due_today' => Task::assignedTo($userId)->whereDate('due_date', now())
                ->whereNotIn('status', ['completed', 'cancelled'])
                ->count(),
            'completion_rate' => 0,
        ];

        // Calculate completion rate
        if ($stats['total'] > 0) {
            $stats['completion_rate'] = round(($stats['completed'] / $stats['total']) * 100, 1);
        }

        // ========== TASKS DUE TODAY ==========
        $dueTodayTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->orderBy('due_time')
            ->get();

        // ========== OVERDUE TASKS ==========
        $overdueTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', '<', now())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->get();

        // ========== UPCOMING TASKS (Next 7 days) ==========
        $upcomingTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', '>', now())
            ->whereDate('due_date', '<=', now()->addDays(7))
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
            ->limit(10)
            ->get();

        // ========== RECENTLY COMPLETED TASKS ==========
        $recentCompletedTasks = Task::assignedTo($userId)
            ->with(['creator'])
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->limit(5)
            ->get();

        // ========== TASKS BY PRIORITY (for chart) ==========
        $tasksByPriority = [
            'urgent' => Task::assignedTo($userId)->where('priority', 'urgent')->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'high' => Task::assignedTo($userId)->where('priority', 'high')->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'medium' => Task::assignedTo($userId)->where('priority', 'medium')->whereNotIn('status', ['completed', 'cancelled'])->count(),
            'low' => Task::assignedTo($userId)->where('priority', 'low')->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ];

        // ========== WEEKLY TASK TREND ==========
        $weeklyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $completed = Task::assignedTo($userId)
                ->whereDate('completed_at', $date)
                ->count();
            $created = Task::assignedTo($userId)
                ->whereDate('created_at', $date)
                ->count();

            $weeklyTrend[] = [
                'day' => $date->format('D'),
                'completed' => $completed,
                'created' => $created,
            ];
        }

        // ========== NOTIFICATIONS ==========
        $recentNotifications = UserNotification::with('notification')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $unreadCount = UserNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();

        // ========== QUICK STATS FOR CARDS ==========
        $quickStats = [
            ['label' => 'Total Tasks', 'value' => $stats['total'], 'color' => 'blue', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2'],
            ['label' => 'Pending', 'value' => $stats['pending'], 'color' => 'yellow', 'icon' => 'M12 8v4l3 3M12 2a10 10 0 1010 10A10 10 0 0012 2z'],
            ['label' => 'In Progress', 'value' => $stats['in_progress'], 'color' => 'blue', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['label' => 'Completed', 'value' => $stats['completed'], 'color' => 'green', 'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
            ['label' => 'Overdue', 'value' => $stats['overdue'], 'color' => 'red', 'icon' => 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
        ];

        return view('staff.dashboard.index', compact(
            'stats',
            'dueTodayTasks',
            'overdueTasks',
            'upcomingTasks',
            'recentCompletedTasks',
            'tasksByPriority',
            'weeklyTrend',
            'recentNotifications',
            'unreadCount',
            'quickStats'
        ));
    }
}
