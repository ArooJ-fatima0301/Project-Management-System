<?php

namespace App\Services;

use App\Models\Project;
use App\Models\User;
use App\Jobs\SendProjectStatusChangedNotification;

class ProjectService
{
    public function createProject(array $data, User $creator): Project
    {
        $project = Project::create([
            'name'        => $data['name'],
            'description' => $data['description'] ?? null,
            'start_date'  => $data['start_date'],
            'end_date'    => $data['end_date'],
            'status'      => $data['status'],
            'created_by'  => $creator->id,
        ]);

        // Always add creator as manager of the project
        $members = [$creator->id => ['role_in_project' => 'manager']];

        if (!empty($data['members'])) {
            foreach ($data['members'] as $memberId) {
                if ($memberId != $creator->id) {
                    $members[$memberId] = ['role_in_project' => 'member'];
                }
            }
        }

        $project->members()->sync($members);

        activity()->causedBy($creator)
            ->performedOn($project)
            ->log('Created project');

        return $project;
    }

    public function updateProject(Project $project, array $data, ?User $updater = null): Project
    {
        // Capture old status before updating
        $oldStatus = $project->status;

        $project->update($data);

        // Sync members if provided
        if (isset($data['members'])) {
            $members = [$project->created_by => ['role_in_project' => 'manager']];
            foreach ($data['members'] as $memberId) {
                if ($memberId != $project->created_by) {
                    $members[$memberId] = ['role_in_project' => 'member'];
                }
            }
            $project->members()->sync($members);
        }

        $project = $project->fresh(['members']);

        if ($oldStatus !== $project->status) {
            SendProjectStatusChangedNotification::dispatch($project, $oldStatus);
        }

        $actor = $updater ?? auth()->user();
        activity()->causedBy($actor)
            ->performedOn($project)
            ->log('Updated project');

        return $project;
    }

    public function getProjectsForUser(User $user, array $filters = [])
    {
        $query = Project::with(['creator', 'members', 'tasks']);

        // Admins see all; managers and employees see projects they belong to.
        if (! $user->isAdmin()) {
            $query->whereHas('members', fn($q) => $q->where('user_id', $user->id));
        }

        // Apply filters
        $query->byStatus($filters['status'] ?? null)
              ->search($filters['search'] ?? null)
              ->dateRange($filters['date_from'] ?? null, $filters['date_to'] ?? null);

        return $query->latest()->paginate(10);
    }
}
