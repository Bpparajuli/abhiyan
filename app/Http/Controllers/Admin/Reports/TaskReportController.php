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

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        if ($request->assigned_to) {
            $query->assignedTo($request->assigned_to);
        }

        if ($request->date_from) {
            $query->whereDate('due_date', '>=', $request->date_from);
        }

        if ($request->date_to) {
            $query->whereDate('due_date', '<=', $request->date_to);
        }

        $tasks = $query->orderBy('due_date', 'desc')->paginate(30);

        // Staff performance statistics
        $staffPerformance = User::whereIn('role', ['admin', 'staff'])
            ->withCount(['tasksAssigned' => function ($q) {
                $q->where('status', 'completed');
            }])
            ->withCount('tasksAssigned')
            ->get()
            ->map(function ($user) {
                $total = $user->tasks_assigned_count;
                $completed = $user->tasks_assigned_completed_count;
                return [
                    'name' => $user->name,
                    'total_tasks' => $total,
                    'completed_tasks' => $completed,
                    'completion_rate' => $total > 0 ? round(($completed / $total) * 100, 1) : 0,
                ];
            });

        $summary = [
            'total_tasks' => Task::count(),
            'completed_tasks' => Task::where('status', 'completed')->count(),
            'pending_tasks' => Task::where('status', 'pending')->count(),
            'overdue_tasks' => Task::overdue()->count(),
            'completion_rate' => Task::count() > 0 ? round((Task::where('status', 'completed')->count() / Task::count()) * 100, 1) : 0,
        ];

        $tasksByPriority = [
            'low' => Task::where('priority', 'low')->count(),
            'medium' => Task::where('priority', 'medium')->count(),
            'high' => Task::where('priority', 'high')->count(),
            'urgent' => Task::where('priority', 'urgent')->count(),
        ];

        $users = User::whereIn('role', ['admin', 'staff'])->get();

        return view('admin.reports.tasks', compact('tasks', 'summary', 'staffPerformance', 'tasksByPriority', 'users'));
    }
}
