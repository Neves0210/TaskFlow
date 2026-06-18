<?php

namespace App\Console\Commands;

use App\Enums\TaskStatus;
use App\Models\Task;
use App\Notifications\TaskDueSoonNotification;
use Illuminate\Console\Command;

class SendTaskDueSoonNotifications extends Command
{
    protected $signature = 'taskflow:notify-due-soon';

    protected $description = 'Notifica responsaveis por tarefas que vencem nos proximos dois dias.';

    public function handle(): int
    {
        Task::query()
            ->with('assignedUser')
            ->whereNotNull('assigned_user_id')
            ->whereNull('due_soon_notified_at')
            ->where('status', '!=', TaskStatus::Completed->value)
            ->whereBetween('due_date', [now()->toDateString(), now()->addDays(2)->toDateString()])
            ->each(function (Task $task): void {
                $task->assignedUser?->notify(new TaskDueSoonNotification($task));
                $task->forceFill(['due_soon_notified_at' => now()])->save();
            });

        $this->info('Notificacoes de vencimento enviadas.');

        return self::SUCCESS;
    }
}
