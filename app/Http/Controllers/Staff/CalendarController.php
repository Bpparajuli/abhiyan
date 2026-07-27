<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        return view('staff.tasks.calendar');
    }

    public function getEvents(Request $request)
    {
        $userId = auth()->id();
        $start = $request->start;
        $end = $request->end;

        $tasks = Task::assignedTo($userId)
            ->whereBetween('due_date', [$start, $end])
            ->get();

        $events = [];
        foreach ($tasks as $task) {
            $events[] = [
                'id' => $task->id,
                'title' => $task->title,
                'start' => $task->due_date->format('Y-m-d') . ($task->due_time ? 'T' . $task->due_time->format('H:i:s') : ''),
                'color' => $this->getPriorityColor($task->priority),
                'extendedProps' => [
                    'status' => $task->status,
                    'priority' => $task->priority,
                ],
            ];
        }

        return response()->json($events);
    }

    private function getPriorityColor($priority)
    {
        return match ($priority) {
            'urgent' => '#ef4444',
            'high' => '#f59e0b',
            'medium' => '#3b82f6',
            'low' => '#10b981',
            default => '#6b7280',
        };
    }
}
