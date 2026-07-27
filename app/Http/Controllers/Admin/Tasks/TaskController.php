<?php

namespace App\Http\Controllers\Admin\Tasks;

use App\Http\Controllers\Controller;
use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->middleware('admin');
        $this->taskService = $taskService;
    }

    public function index(Request $request)
    {
        $query = Task::with(['creator', 'assignments.user', 'booking']);

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->priority) {
            $query->where('priority', $request->priority);
        }

        if ($request->assigned_to) {
            $query->assignedTo($request->assigned_to);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', "%{$request->search}%")
                    ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $tasks = $query->orderBy('due_date')->paginate(20);

        $stats = $this->taskService->getTaskStats();
        $users = User::whereIn('role', ['admin', 'staff'])->get();

        return view('admin.tasks.index', compact('tasks', 'stats', 'users'));
    }

    public function kanban()
    {
        $kanbanTasks = $this->taskService->getKanbanTasks();
        $users = User::whereIn('role', ['admin', 'staff'])->get();

        return view('admin.tasks.kanban', compact('kanbanTasks', 'users'));
    }

    public function create()
    {
        $bookings = Booking::whereIn('status', ['pending', 'confirmed'])->get();
        $users = User::whereIn('role', ['admin', 'staff'])->get();

        return view('admin.tasks.create', compact('bookings', 'users'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'required|date',
            'due_time' => 'nullable|date_format:H:i',
            'booking_id' => 'nullable|exists:bookings,id',
            'assigned_to' => 'required|array',
            'assigned_to.*' => 'exists:users,id',
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?? null,
            'booking_id' => $validated['booking_id'] ?? null,
            'source' => $validated['booking_id'] ? 'booking' : 'plain',
            'created_by' => auth()->id(),
            'status' => 'pending',
        ]);

        foreach ($validated['assigned_to'] as $userId) {
            $this->taskService->assignTask($task, $userId);
        }

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task created and assigned successfully.');
    }

    public function show(Task $task)
    {
        $task->load(['creator', 'assignments.user', 'comments.user', 'booking']);

        return view('admin.tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $bookings = Booking::whereIn('status', ['pending', 'confirmed'])->get();
        $users = User::whereIn('role', ['admin', 'staff'])->get();
        $assignedUserIds = $task->assignments->pluck('user_id')->toArray();

        return view('admin.tasks.edit', compact('task', 'bookings', 'users', 'assignedUserIds'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high,urgent',
            'status' => 'required|in:pending,in_progress,review,completed,cancelled',
            'due_date' => 'required|date',
            'due_time' => 'nullable|date_format:H:i',
            'booking_id' => 'nullable|exists:bookings,id',
            'assigned_to' => 'required|array',
            'assigned_to.*' => 'exists:users,id',
        ]);

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'priority' => $validated['priority'],
            'due_date' => $validated['due_date'],
            'due_time' => $validated['due_time'] ?? null,
            'booking_id' => $validated['booking_id'] ?? null,
        ]);

        // Update assignments
        $currentAssignments = $task->assignments->pluck('user_id')->toArray();
        $newAssignments = $validated['assigned_to'];

        // Remove assignments not in new list
        foreach (array_diff($currentAssignments, $newAssignments) as $userId) {
            $task->assignments()->where('user_id', $userId)->delete();
        }

        // Add new assignments
        foreach (array_diff($newAssignments, $currentAssignments) as $userId) {
            $this->taskService->assignTask($task, $userId);
        }

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function updateStatus(Request $request, Task $task)
    {
        $request->validate([
            'status' => 'required|in:pending,in_progress,review,completed,cancelled',
        ]);

        $this->taskService->updateStatus($task, $request->status, auth()->id());

        return response()->json(['success' => true]);
    }

    public function addComment(Request $request, Task $task)
    {
        $request->validate([
            'comment' => 'required|string',
        ]);

        $task->comments()->create([
            'user_id' => auth()->id(),
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Comment added successfully.');
    }

    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task moved to trash.');
    }

    public function restore($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        $task->restore();

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task restored successfully.');
    }

    public function forceDelete($id)
    {
        $task = Task::withTrashed()->findOrFail($id);
        $task->forceDelete();

        return redirect()->route('admin.tasks.index')
            ->with('success', 'Task permanently deleted.');
    }
}
