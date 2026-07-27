<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->middleware('auth');
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $userId = auth()->id();
        $query = Task::with(['creator', 'booking'])->assignedTo($userId);
        if ($request->status) $query->where('status', $request->status);

        $tasks = $query->orderBy('due_date')->paginate(20);

        $stats = [
            'total' => Task::assignedTo($userId)->count(),
            'pending' => Task::assignedTo($userId)->where('status', 'pending')->count(),
            'in_progress' => Task::assignedTo($userId)->where('status', 'in_progress')->count(),
            'completed' => Task::assignedTo($userId)->where('status', 'completed')->count(),
            'overdue' => Task::assignedTo($userId)->whereDate('due_date', '<', now())->whereNotIn('status', ['completed', 'cancelled'])->count(),
        ];

        return view('staff.tasks.index', compact('tasks', 'stats'));
    }

    public function show(Task $task)
    {
        if (!$task->assignments()->where('user_id', auth()->id())->exists() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $task->load(['creator', 'assignments.user', 'comments.user', 'booking']);
        return view('staff.tasks.show', compact('task'));
    }

    public function updateStatus(Request $request, Task $task)
    {
        if (!$task->assignments()->where('user_id', auth()->id())->exists() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate(['status' => 'required|in:pending,in_progress,review,completed,cancelled']);
        $this->taskService->updateStatus($task, $request->status, auth()->id());

        return redirect()->back()->with('success', 'Task status updated.');
    }

    public function addComment(Request $request, Task $task)
    {
        if (!$task->assignments()->where('user_id', auth()->id())->exists() && !auth()->user()->isAdmin()) {
            abort(403);
        }

        $request->validate(['comment' => 'required|string']);
        $task->comments()->create(['user_id' => auth()->id(), 'comment' => $request->comment]);

        return redirect()->back()->with('success', 'Comment added successfully.');
    }
}
