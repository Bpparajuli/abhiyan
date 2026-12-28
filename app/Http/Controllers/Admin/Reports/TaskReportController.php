<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use App\Models\User;
use Illuminate\Http\Request;

class TaskReportController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index(Request $request)
    {
        $query = Task::with(['creator', 'assignments.user']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        if ($request->filled('assigned_to')) {
            $query->assignedTo((int) $request->assigned_to);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('due_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('due_date', '<=', $request->date_to);
        }

        $tasks = $query->orderByDesc('due_date')->paginate(30)->withQueryString();

        $staffPerformance = User::whereIn('role', ['super_admin', 'admin', 'staff'])
            ->withCount([
                'tasksAssigned as total_tasks',
                'tasksAssigned as completed_tasks' => fn ($q) => $q->where('tasks.status', 'completed'),
            ])
            ->get()
            ->map(function (User $user) {
                $total = (int) $user->total_tasks;
                $completed = (int) $user->completed_tasks;

                return [
                    'name' => $user->name,
                    'total_tasks' => $total,
                    'completed_tasks' => $completed,
                    'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
                ];
            });

        $today = now()->toDateString();
        $row = Task::query()
            ->selectRaw('COUNT(*) as total_tasks')
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tasks")
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_tasks")
            ->selectRaw("SUM(CASE WHEN due_date < ? AND status NOT IN ('completed', 'cancelled') THEN 1 ELSE 0 END) as overdue_tasks", [$today])
            ->selectRaw("SUM(CASE WHEN priority = 'low' THEN 1 ELSE 0 END) as p_low")
            ->selectRaw("SUM(CASE WHEN priority = 'medium' THEN 1 ELSE 0 END) as p_medium")
            ->selectRaw("SUM(CASE WHEN priority = 'high' THEN 1 ELSE 0 END) as p_high")
            ->selectRaw("SUM(CASE WHEN priority = 'urgent' THEN 1 ELSE 0 END) as p_urgent")
            ->first();

        $totalTasks = (int) ($row->total_tasks ?? 0);
        $completedTasks = (int) ($row->completed_tasks ?? 0);

        $summary = [
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'pending_tasks' => (int) ($row->pending_tasks ?? 0),
            'overdue_tasks' => (int) ($row->overdue_tasks ?? 0),
            'completion_rate' => $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 1) : 0,
        ];

        $tasksByPriority = [
            'low' => (int) ($row->p_low ?? 0),
            'medium' => (int) ($row->p_medium ?? 0),
            'high' => (int) ($row->p_high ?? 0),
            'urgent' => (int) ($row->p_urgent ?? 0),
        ];

        $users = User::whereIn('role', ['super_admin', 'admin', 'staff'])->get();

        return view('admin.reports.tasks', compact('tasks', 'summary', 'staffPerformance', 'tasksByPriority', 'users'));
    }
}
