<?php

namespace App\Http\Controllers\Admin\Reports;

use App\Http\Controllers\Controller;
use App\Models\User;
use Carbon\Carbon;

class StaffPerformanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function index()
    {
        $users = User::whereIn('role', ['super_admin', 'admin', 'editor', 'staff'])
            ->withCount([
                'tasksAssigned as total_tasks',
                'tasksAssigned as completed_tasks' => fn ($q) => $q->where('tasks.status', 'completed'),
                'assignedLeads as total_leads',
                'assignedLeads as won_leads' => fn ($q) => $q->where('status', 'won'),
                'bookingsCreated as bookings_created',
            ])
            ->with(['tasksAssigned' => function ($q) {
                $q->where('tasks.status', 'completed')
                    ->whereNotNull('tasks.completed_at')
                    ->select('tasks.id', 'tasks.created_at', 'tasks.completed_at');
            }])
            ->orderBy('name')
            ->get();

        $staffPerformance = $users->map(function (User $user) {
            $total = (int) $user->total_tasks;
            $completed = (int) $user->completed_tasks;
            $completionRate = $total > 0 ? round(($completed / $total) * 100, 1) : 0;

            $avgHours = $user->tasksAssigned
                ->map(function ($task) {
                    if (!$task->created_at || !$task->completed_at) {
                        return null;
                    }

                    return Carbon::parse($task->created_at)->diffInMinutes(Carbon::parse($task->completed_at)) / 60;
                })
                ->filter(fn ($v) => $v !== null)
                ->avg();

            return [
                'id' => $user->id,
                'name' => $user->name,
                'role' => $user->role,
                'total_tasks' => $total,
                'completed_tasks' => $completed,
                'completion_rate' => $completionRate,
                'avg_completion_time' => $avgHours !== null ? round($avgHours, 1) . ' hrs' : 'N/A',
                'total_leads' => (int) $user->total_leads,
                'won_leads' => (int) $user->won_leads,
                'lead_conversion_rate' => $user->total_leads > 0
                    ? round(($user->won_leads / $user->total_leads) * 100, 1)
                    : 0,
                'bookings_created' => (int) $user->bookings_created,
            ];
        })->all();

        return view('admin.reports.staff-performance', compact('staffPerformance'));
    }
}
