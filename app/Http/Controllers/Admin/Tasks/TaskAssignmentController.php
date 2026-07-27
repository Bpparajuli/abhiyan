<?php

namespace App\Http\Controllers\Admin\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Crm\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskAssignmentController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->middleware('admin');
        $this->taskService = $taskService;
    }

    public function index()
    {
        $tasks = Task::with(['assignments.user', 'creator'])
            ->whereHas('assignments')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('admin.tasks.assignments', compact('tasks'));
    }

    public function assign(Request $request, Task $task)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $this->taskService->assignTask($task, $request->user_id);

        return redirect()->back()->with('success', 'Task assigned successfully.');
    }

    public function reassign(Request $request, Task $task)
    {
        $request->validate([
            'from_user_id' => 'required|exists:users,id',
            'to_user_id' => 'required|exists:users,id',
        ]);

        // Remove from old user
        $task->assignments()->where('user_id', $request->from_user_id)->delete();

        // Assign to new user
        $this->taskService->assignTask($task, $request->to_user_id);

        return redirect()->back()->with('success', 'Task reassigned successfully.');
    }

    public function unassign(Task $task, User $user)
    {
        $task->assignments()->where('user_id', $user->id)->delete();

        return redirect()->back()->with('success', 'User unassigned from task.');
    }
}
