<?php

namespace App\Services;

use App\Models\Crm\Notification;
use App\Models\Crm\Task;
use App\Models\Crm\UserNotification;

class NotificationService
{
    public function sendInApp(array $data, array $userIds): void
    {
        $userIds = array_values(array_unique(array_filter(array_map('intval', $userIds))));
        if (empty($userIds)) {
            return;
        }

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
        if (!$task->created_by) {
            return;
        }

        $this->sendInApp([
            'title' => 'Task Completed',
            'message' => "Task has been completed: {$task->title}",
            'type' => 'task_completed',
            'data' => ['task_id' => $task->id],
        ], [(int) $task->created_by]);
    }

    public function sendTaskReminder(Task $task): void
    {
        $userIds = $task->assignments()->pluck('user_id')->all();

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
            ->orderByDesc('created_at')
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
