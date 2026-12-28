<?php

namespace App\Console\Commands;

use App\Models\Crm\Task;
use App\Services\NotificationService;
use Illuminate\Console\Command;

class SendTaskReminders extends Command
{
    protected $signature = 'tasks:send-reminders {--hours= : Override reminder lead hours}';

    protected $description = 'Send in-app reminders for upcoming uncompleted tasks due soon.';

    public function handle(NotificationService $notificationService): int
    {
        $hours = (int) ($this->option('hours') ?: config('notification-channels.task_reminder_hours_before', 24));
        $windowEnd = now()->addHours($hours)->toDateString();

        $tasks = Task::query()
            ->whereNotIn('status', ['completed', 'cancelled'])
            ->whereNull('reminded_at')
            ->whereDate('due_date', '<=', $windowEnd)
            ->get();

        $sent = 0;
        foreach ($tasks as $task) {
            $notificationService->sendTaskReminder($task);
            $sent++;
        }

        $this->info("Sent {$sent} task reminder(s).");

        return self::SUCCESS;
    }
}
