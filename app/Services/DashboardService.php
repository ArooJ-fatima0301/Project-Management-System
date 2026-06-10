<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class DashboardService
{
    public function getStats(User $user): array
    {
        $projectQuery = $this->getProjectQuery($user);
        $taskQuery    = $this->getTaskQuery($user);

        return [
            'total_projects'     => (clone $projectQuery)->count(),
            'active_projects'    => (clone $projectQuery)->where('status', 'active')->count(),
            'completed_projects' => (clone $projectQuery)->where('status', 'completed')->count(),
            'pending_tasks'      => (clone $taskQuery)->whereIn('status', ['to_do', 'in_progress'])->count(),
            'completed_tasks'    => (clone $taskQuery)->where('status', 'completed')->count(),
            'overdue_tasks'      => (clone $taskQuery)->overdue()->count(),
            'team_productivity'  => $this->getTeamProductivity($user),
        ];
    }

    private function getProjectQuery(User $user)
    {
        $query = Project::query();
        if (! $user->isAdmin()) {
            $query->whereHas('members', fn($q) => $q->where('user_id', $user->id));
        }
        return $query;
    }

    private function getTaskQuery(User $user)
    {
        $query = Task::query();
        if ($user->isEmployee()) {
            $query->where('assigned_to', $user->id);
        } elseif ($user->isManager()) {
            $query->whereHas('project.members', fn($q) => $q->where('user_id', $user->id));
        }
        return $query;
    }

    private function getTeamProductivity(User $user): Collection
    {
        if ($user->isEmployee()) {
            return new Collection();
        }

        $query = User::role('employee')
            ->withCount([
                'tasks as total_tasks',
                'tasks as completed_tasks' => fn($q) => $q->where('status', 'completed'),
            ]);

        // Managers only see productivity of employees in their projects
        if ($user->isManager()) {
            $query->whereHas('tasks', fn($q) =>
                $q->whereHas('project', fn($q2) =>
                    $q2->whereHas('members', fn($memberQuery) => $memberQuery->where('user_id', $user->id))
                )
            );
        }

        return $query->orderBy('name')->get();
    }
}
