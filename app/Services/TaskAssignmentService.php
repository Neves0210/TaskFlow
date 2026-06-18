<?php

namespace App\Services;

use App\Models\Task;
use App\Notifications\TaskAssignedNotification;

class TaskAssignmentService
{
    public function notifyAssignee(Task $task): void
    {
        if ($task->assignedUser === null) {
            return;
        }

        $task->assignedUser->notify(new TaskAssignedNotification($task));
    }
}
