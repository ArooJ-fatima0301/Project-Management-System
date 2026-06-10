<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Employee can only see their own tasks; managers/admin see all
    public function view(User $user, Task $task): bool
    {
        if ($user->isAdmin()) return true;
        if ($user->isManager()) {
            return $task->project->members()->whereKey($user->id)->exists();
        }
        return $task->assigned_to === $user->id;
    }

    // Only managers and admins can create tasks
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    // Managers can update any task in their projects; employees can update status only
    public function update(User $user, Task $task): bool
    {
        if ($user->isAdmin()) return true;
        if ($user->isManager()) {
            return $task->project->members()->whereKey($user->id)->exists();
        }
        // Employee can only update tasks assigned to them
        return $task->assigned_to === $user->id;
    }

    // Only managers and admins can delete tasks
    public function delete(User $user, Task $task): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isManager() && $task->project->members()->whereKey($user->id)->exists();
    }

    // Only managers/admin can assign tasks to employees
    public function assign(User $user, Task $task): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isManager() && $task->project->members()->whereKey($user->id)->exists();
    }
}
