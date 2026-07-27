<?php

namespace App\Services;

use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\Crm\TaskAssignment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class TaskService
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function createTaskFromBooking(Booking $booking): void
    {
        $tasks = [
            [
                'title' => 'Verify Customer Documents',
                'description' => 'Please verify travel documents for booking #' . $booking->booking_number,
                'priority' => 'high',
                'due_days' => 3,
                'assign_to_role' => 'staff',
            ],
            [
                'title' => 'Send Confirmation Email',
                'description' => 'Send booking confirmation with itinerary to customer',
                'priority' => 'medium',
                'due_days' => 1,
                'assign_to_role' => 'admin',
            ],
            [
                'title' => 'Arrange Transportation',
                'description' => 'Book transportation for the travel dates',
                'priority' => 'medium',
                'due_days' => 7,
                'assign_to_role' => 'staff',
            ],
        ];

        foreach ($tasks as $taskData) {
            $task = Task::create([
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'source' => 'booking',
                'booking_id' => $booking->id,
                'priority' => $taskData['priority'],
                'due_date' => now()->addDays($taskData['due_days']),
                'created_by' => 1,
                'status' => 'pending',
            ]);

            $this->assignTaskToRole($task, $taskData['assign_to_role']);
        }
    }

    public function assignTaskToRole(Task $task, string $role): void
    {
        $users = User::where('role', $role)->get();

        foreach ($users as $user) {
            $this->assignTask($task, $user->id);
        }
    }

    public function assignTask(Task $task, int $userId): void
    {
        $existing = TaskAssignment::where('task_id', $task->id)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return;
        }

        TaskAssignment::create([
            'task_id' => $task->id,
            'user_id' => $userId,
            'status' => 'assigned',
        ]);

        $this->notificationService->sendTaskAssigned($task, $userId);
    }

    public function updateStatus(Task $task, string $status, ?int $userId = null): void
    {
        $task->update(['status' => $status]);

        if ($status === 'completed') {
            $task->update([
                'completed_by' => $userId ?? auth()->id(),
                'completed_at' => now(),
            ]);

            $this->notificationService->sendTaskCompleted($task);
        }

        if ($userId) {
            $assignment = TaskAssignment::where('task_id', $task->id)
                ->where('user_id', $userId)
                ->first();
            if ($assignment) {
                if ($status === 'completed') {
                    $assignment->complete();
                } elseif ($status === 'in_progress' && $assignment->status === 'assigned') {
                    $assignment->accept();
                }
            }
        }
    }

    public function getTaskStats($userId = null): array
    {
        $query = Task::query();

        if ($userId) {
            $query->assignedTo($userId);
        }

        return [
            'total' => (clone $query)->count(),
            'pending' => (clone $query)->where('status', 'pending')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'review' => (clone $query)->where('status', 'review')->count(),
            'completed' => (clone $query)->where('status', 'completed')->count(),
            'overdue' => (clone $query)->overdue()->count(),
            'due_today' => (clone $query)->dueToday()->count(),
        ];
    }

    public function getKanbanTasks($userId = null): array
    {
        $query = Task::with(['assignments.user', 'creator']);

        if ($userId) {
            $query->assignedTo($userId);
        }

        return [
            'pending' => (clone $query)->where('status', 'pending')->orderBy('due_date')->get(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->orderBy('due_date')->get(),
            'review' => (clone $query)->where('status', 'review')->orderBy('due_date')->get(),
            'completed' => (clone $query)->where('status', 'completed')->orderByDesc('completed_at')->limit(20)->get(),
        ];
    }
}
