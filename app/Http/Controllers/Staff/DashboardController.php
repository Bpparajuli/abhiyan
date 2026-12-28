<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use App\Models\Crm\UserNotification;
use App\Services\NotificationService;
use App\Services\TaskService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    protected TaskService $taskService;
    protected NotificationService $notificationService;

    public function __construct(TaskService $taskService, NotificationService $notificationService)
    {
        $this->middleware('auth');
        $this->taskService = $taskService;
        $this->notificationService = $notificationService;
    }

    public function index()
    {
        $userId = (int) auth()->id();
        $today = now()->toDateString();

        $row = Task::assignedTo($userId)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress")
            ->selectRaw("SUM(CASE WHEN status = 'review' THEN 1 ELSE 0 END) as review")
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->selectRaw("SUM(CASE WHEN due_date < ? AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as overdue", [$today])
            ->selectRaw("SUM(CASE WHEN due_date = ? AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as due_today", [$today])
            ->selectRaw("SUM(CASE WHEN priority = 'urgent' AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as p_urgent")
            ->selectRaw("SUM(CASE WHEN priority = 'high' AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as p_high")
            ->selectRaw("SUM(CASE WHEN priority = 'medium' AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as p_medium")
            ->selectRaw("SUM(CASE WHEN priority = 'low' AND status NOT IN ('completed','cancelled') THEN 1 ELSE 0 END) as p_low")
            ->first();

        $total = (int) ($row->total ?? 0);
        $completed = (int) ($row->completed ?? 0);

        $stats = [
            'total' => $total,
            'pending' => (int) ($row->pending ?? 0),
            'in_progress' => (int) ($row->in_progress ?? 0),
            'review' => (int) ($row->review ?? 0),
            'completed' => $completed,
            'overdue' => (int) ($row->overdue ?? 0),
            'due_today' => (int) ($row->due_today ?? 0),
            'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
        ];

        $priorityOrderSql = "CASE priority WHEN 'urgent' THEN 1 WHEN 'high' THEN 2 WHEN 'medium' THEN 3 WHEN 'low' THEN 4 ELSE 5 END";

        $dueTodayTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', $today)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderByRaw($priorityOrderSql)
            ->orderBy('due_time')
            ->get();

        $overdueTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', '<', $today)
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->get();

        $upcomingTasks = Task::assignedTo($userId)
            ->with(['creator', 'booking'])
            ->whereDate('due_date', '>', $today)
            ->whereDate('due_date', '<=', now()->addDays(7)->toDateString())
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->orderBy('due_date')
            ->orderByRaw($priorityOrderSql)
            ->limit(10)
            ->get();

        $recentCompletedTasks = Task::assignedTo($userId)
            ->with(['creator'])
            ->where('status', 'completed')
            ->orderByDesc('completed_at')
            ->limit(5)
            ->get();

        $tasksByPriority = [
            'urgent' => (int) ($row->p_urgent ?? 0),
            'high' => (int) ($row->p_high ?? 0),
            'medium' => (int) ($row->p_medium ?? 0),
            'low' => (int) ($row->p_low ?? 0),
        ];

        $weekStart = now()->subDays(6)->startOfDay();
        $weekTasks = Task::assignedTo($userId)
            ->where(function ($q) use ($weekStart) {
                $q->where('created_at', '>=', $weekStart)
                    ->orWhere('completed_at', '>=', $weekStart);
            })
            ->get(['created_at', 'completed_at']);

        $weeklyTrend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dayStr = $date->toDateString();
            $weeklyTrend[] = [
                'day' => $date->format('D'),
                'completed' => $weekTasks
                    ->filter(fn ($t) => $t->completed_at && Carbon::parse($t->completed_at)->toDateString() === $dayStr)
                    ->count(),
                'created' => $weekTasks
                    ->filter(fn ($t) => $t->created_at && Carbon::parse($t->created_at)->toDateString() === $dayStr)
                    ->count(),
            ];
        }

        $recentNotifications = UserNotification::with('notification')
            ->where('user_id', $userId)
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $unreadCount = UserNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();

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
