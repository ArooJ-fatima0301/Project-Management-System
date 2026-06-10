<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Jobs\SendTaskAssignedNotification;

class TaskService
{
    public function createTask(array $data, User $creator): Task
    {
        $task = Task::create([
            ...$data,
            'created_by' => $creator->id,
        ]);

        $this->ensureAssigneeIsProjectMember($task);

        if ($task->assigned_to && $task->assignee) {
            SendTaskAssignedNotification::dispatch($task);
        }

        activity()->causedBy($creator)
            ->performedOn($task)
            ->log('Created task');

        return $task;
    }

    public function updateTask(Task $task, array $data, ?User $updater = null): Task
    {
        $oldAssignee = $task->assigned_to;

        $task->update($data);
        $task = $task->fresh(['assignee', 'project']);

        $this->ensureAssigneeIsProjectMember($task);

        // Only notify if the assigned person actually changed
        if (isset($data['assigned_to'])
            && $data['assigned_to'] != $oldAssignee
            && $task->assignee) {
            SendTaskAssignedNotification::dispatch($task);
        }

        $actor = $updater ?? auth()->user();
        activity()->causedBy($actor)
            ->performedOn($task)
            ->log('Updated task');

        return $task;
    }

    public function getTasksForUser(User $user, array $filters = [])
    {
        $query = Task::with(['project', 'assignee', 'creator']);

        // Scope by role
        if ($user->isEmployee()) {
            $query->where('assigned_to', $user->id);
        } elseif ($user->isManager()) {
            $query->whereHas('project', function ($q) use ($user) {
                $q->whereHas('members', fn($memberQuery) => $memberQuery->where('user_id', $user->id));
            });
        }

        // Apply filters
        $query->byStatus($filters['status'] ?? null)
              ->byPriority($filters['priority'] ?? null)
              ->byAssignee($filters['assigned_to'] ?? null)
              ->search($filters['search'] ?? null)
              ->dueBetween($filters['due_from'] ?? null, $filters['due_to'] ?? null);

        return $query->latest()->paginate(10);
    }

    private function ensureAssigneeIsProjectMember(Task $task): void
    {
        if (! $task->assigned_to || ! $task->project) {
            return;
        }

        if (! $task->project->members()->whereKey($task->assigned_to)->exists()) {
            $task->project->members()->attach($task->assigned_to, [
                'role_in_project' => 'member',
            ]);
        }
    }
}
