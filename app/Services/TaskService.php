<?php

namespace App\Services;

use App\Models\Booking\Booking;
use App\Models\Crm\Task;
use App\Models\Crm\TaskAssignment;
use App\Models\User;

class TaskService
{
    protected NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function createTaskFromBooking(Booking $booking): void
    {
        // Guard against duplicate auto-tasks when a booking is updated repeatedly.
        if (Task::where('booking_id', $booking->id)->where('source', 'booking')->exists()) {
            return;
        }

        $creatorId = auth()->id()
            ?? $booking->created_by
            ?? User::whereIn('role', ['super_admin', 'admin'])->value('id');

        if (!$creatorId) {
            return;
        }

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
                'customer_id' => $booking->customer_id,
                'priority' => $taskData['priority'],
                'due_date' => now()->addDays($taskData['due_days'])->toDateString(),
                'created_by' => $creatorId,
                'status' => 'pending',
            ]);

            $this->assignTaskToRole($task, $taskData['assign_to_role']);
        }
    }

    public function assignTaskToRole(Task $task, string $role): void
    {
        $users = User::where('role', $role)->where('status', 'active')->get();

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
        $attributes = ['status' => $status];

        if ($status === 'completed') {
            $attributes['completed_by'] = $userId ?? auth()->id();
            $attributes['completed_at'] = now();
        }

        $task->update($attributes);

        if ($status === 'completed') {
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

    public function getTaskStats(?int $userId = null): array
    {
        $query = Task::query();

        if ($userId) {
            $query->assignedTo($userId);
        }

        $today = now()->toDateString();

        $row = (clone $query)
            ->selectRaw('COUNT(*) as total')
            ->selectRaw("SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending")
            ->selectRaw("SUM(CASE WHEN status = 'in_progress' THEN 1 ELSE 0 END) as in_progress")
            ->selectRaw("SUM(CASE WHEN status = 'review' THEN 1 ELSE 0 END) as review")
            ->selectRaw("SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed")
            ->selectRaw("SUM(CASE WHEN due_date < ? AND status NOT IN ('completed', 'cancelled') THEN 1 ELSE 0 END) as overdue", [$today])
            ->selectRaw("SUM(CASE WHEN due_date = ? AND status NOT IN ('completed', 'cancelled') THEN 1 ELSE 0 END) as due_today", [$today])
            ->first();

        return [
            'total' => (int) ($row->total ?? 0),
            'pending' => (int) ($row->pending ?? 0),
            'in_progress' => (int) ($row->in_progress ?? 0),
            'review' => (int) ($row->review ?? 0),
            'completed' => (int) ($row->completed ?? 0),
            'overdue' => (int) ($row->overdue ?? 0),
            'due_today' => (int) ($row->due_today ?? 0),
        ];
    }

    public function getKanbanTasks(?int $userId = null): array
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
