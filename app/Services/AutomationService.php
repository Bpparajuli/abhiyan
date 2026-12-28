<?php

namespace App\Services;

use App\Models\Automation\AutomationRule;
use App\Models\Crm\CrmActivity;
use App\Models\Crm\Lead;
use App\Models\Crm\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AutomationService
{
    public function __construct(protected NotificationService $notificationService)
    {
    }

    /**
     * Execute all active automation rules matching the given event.
     *
     * @param  array<string, mixed>  $context
     */
    public function dispatch(string $event, array $context = []): int
    {
        $rules = AutomationRule::forEvent($event)->get();
        $executed = 0;

        foreach ($rules as $rule) {
            if (!$this->matchesConditions($rule->conditions ?? [], $context)) {
                continue;
            }

            foreach (($rule->actions ?? []) as $action) {
                $this->runAction($action, $context, $rule);
            }

            $rule->increment('run_count');
            $rule->update(['last_run_at' => now()]);
            $executed++;
        }

        return $executed;
    }

    protected function matchesConditions(array $conditions, array $context): bool
    {
        foreach ($conditions as $key => $expected) {
            $actual = data_get($context, $key);
            if ($expected !== null && $expected !== '' && (string) $actual !== (string) $expected) {
                return false;
            }
        }

        return true;
    }

    protected function runAction(array $action, array $context, AutomationRule $rule): void
    {
        $type = $action['type'] ?? '';
        $subject = $context['subject'] ?? null;

        switch ($type) {
            case 'create_task':
                $assigneeId = (int) ($action['user_id'] ?? User::whereIn('role', ['super_admin', 'admin'])->value('id'));
                if (!$assigneeId) {
                    return;
                }
                $task = Task::create([
                    'title' => $action['title'] ?? "Follow up ({$rule->name})",
                    'description' => $action['description'] ?? "Auto-created by automation rule: {$rule->name}",
                    'source' => 'automation',
                    'lead_id' => $subject instanceof Lead ? $subject->id : ($context['lead_id'] ?? null),
                    'booking_id' => $context['booking_id'] ?? null,
                    'customer_id' => $context['customer_id'] ?? null,
                    'priority' => $action['priority'] ?? 'medium',
                    'status' => 'pending',
                    'due_date' => now()->addDays((int) ($action['due_days'] ?? 1))->toDateString(),
                    'created_by' => $assigneeId,
                ]);
                $task->assignments()->create(['user_id' => $assigneeId, 'status' => 'assigned']);
                $this->notificationService->sendTaskAssigned($task, $assigneeId);
                break;

            case 'assign_lead':
                if ($subject instanceof Lead && !empty($action['user_id'])) {
                    $subject->update(['assigned_to' => (int) $action['user_id']]);
                }
                break;

            case 'send_notification':
                $userIds = (array) ($action['user_ids'] ?? User::whereIn('role', ['super_admin', 'admin'])->pluck('id')->all());
                $this->notificationService->sendInApp([
                    'title' => $action['title'] ?? $rule->name,
                    'message' => $action['message'] ?? "Automation triggered for event {$rule->event}",
                    'type' => 'automation',
                    'data' => ['rule_id' => $rule->id],
                ], $userIds);
                break;

            case 'log_activity':
                if ($subject instanceof Model) {
                    CrmActivity::record(
                        $subject,
                        'note',
                        $action['title'] ?? "Automation: {$rule->name}",
                        $action['description'] ?? null
                    );
                }
                break;
        }
    }
}
