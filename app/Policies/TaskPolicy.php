<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->role === UserRole::Admin || $task->assigned_user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function update(User $user, Task $task): bool
    {
        return $user->role === UserRole::Admin || $task->assigned_user_id === $user->id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function restore(User $user, Task $task): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function forceDelete(User $user, Task $task): bool
    {
        return $user->role === UserRole::Admin;
    }
}
