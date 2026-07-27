<?php

namespace App\Services;

use App\Models\Crm\Notification;
use App\Models\Crm\Task;
use App\Models\Crm\UserNotification;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function sendInApp(array $data, array $userIds): void
    {
        $notification = Notification::create([
            'title' => $data['title'],
            'message' => $data['message'],
            'type' => $data['type'],
            'data' => $data['data'] ?? [],
        ]);

        foreach ($userIds as $userId) {
            UserNotification::create([
                'user_id' => $userId,
                'notification_id' => $notification->id,
                'is_read' => false,
            ]);
        }
    }

    public function sendTaskAssigned(Task $task, int $assignedTo): void
    {
        $this->sendInApp([
            'title' => 'New Task Assigned',
            'message' => "You have been assigned: {$task->title}",
            'type' => 'task_assigned',
            'data' => ['task_id' => $task->id],
        ], [$assignedTo]);
    }

    public function sendTaskCompleted(Task $task): void
    {
        $creatorId = $task->created_by;

        $this->sendInApp([
            'title' => 'Task Completed',
            'message' => "Task has been completed: {$task->title}",
            'type' => 'task_completed',
            'data' => ['task_id' => $task->id],
        ], [$creatorId]);
    }

    public function sendTaskReminder(Task $task): void
    {
        $assignedUsers = $task->assignments()->with('user')->get();
        $userIds = $assignedUsers->pluck('user_id')->toArray();

        $this->sendInApp([
            'title' => 'Task Reminder',
            'message' => "Task is due soon: {$task->title} (Due: {$task->due_date->format('M d, Y')})",
            'type' => 'task_reminder',
            'data' => ['task_id' => $task->id],
        ], $userIds);

        $task->update(['reminded_at' => now()]);
    }

    public function getUnreadCount(int $userId): int
    {
        return UserNotification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }

    public function getRecentNotifications(int $userId, int $limit = 10)
    {
        return UserNotification::with('notification')
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();
    }

    public function markAsRead(int $userNotificationId, int $userId): void
    {
        $userNotification = UserNotification::where('id', $userNotificationId)
            ->where('user_id', $userId)
            ->first();

        if ($userNotification) {
            $userNotification->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }
    }
}
