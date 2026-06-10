<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    // Anyone logged in can view the projects list
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Can view a single project if they're a member, manager, or admin
    public function view(User $user, Project $project): bool
    {
        if ($user->isAdmin()) return true;
        return $project->members()->whereKey($user->id)->exists();
    }

    // Only managers and admins can create projects
    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->isManager();
    }

    // Only the project creator or admin can update
    public function update(User $user, Project $project): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isManager() && $project->created_by === $user->id;
    }

    // Only admin or project creator can delete
    public function delete(User $user, Project $project): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isManager() && $project->created_by === $user->id;
    }

    // Only managers/admin can manage members
    public function manageMembers(User $user, Project $project): bool
    {
        if ($user->isAdmin()) return true;
        return $user->isManager() && $project->created_by === $user->id;
    }
}
