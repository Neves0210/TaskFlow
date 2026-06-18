<?php

namespace App\Observers;

use App\Models\Task;
use App\Services\TaskAssignmentService;

class TaskObserver
{
    public function created(Task $task): void
    {
        app(TaskAssignmentService::class)->notifyAssignee($task);
    }

    public function updated(Task $task): void
    {
        if ($task->wasChanged('assigned_user_id')) {
            app(TaskAssignmentService::class)->notifyAssignee($task);
        }
    }
}
