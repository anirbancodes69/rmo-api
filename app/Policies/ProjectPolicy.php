<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function view(User $user, Project $project): bool
    {
        return $user->workspaces()->where('workspaces.id', $project->workspace_id)->exists();
    }

    public function create(User $user): bool
    {
        return true; // Will be validated in controller
    }

    public function update(User $user, Project $project): bool
    {
        return $user->workspaces()
            ->where('workspaces.id', $project->workspace_id)
            ->wherePivot('role', 'admin')
            ->exists();
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->workspaces()
            ->where('workspaces.id', $project->workspace_id)
            ->wherePivot('role', 'admin')
            ->exists();
    }
}
