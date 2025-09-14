<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ProjectPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->current_tenant_id !== null;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project): bool
    {
        return $this->hasAccessToProject($user, $project);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->canManageProjects($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project): bool
    {
        return $this->hasAccessToProject($user, $project) && $this->canManageProjects($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project): bool
    {
        return $this->hasAccessToProject($user, $project) && $this->canManageProjects($user);
    }

    /**
     * Determine whether the user can manage project members.
     */
    public function manageMembers(User $user, Project $project): bool
    {
        return $this->hasAccessToProject($user, $project) && $this->canManageProjects($user);
    }

    /**
     * Check if user has access to the project's tenant
     */
    private function hasAccessToProject(User $user, Project $project): bool
    {
        return $user->current_tenant_id === $project->tenant_id;
    }

    /**
     * Check if user can manage projects based on their role
     */
    private function canManageProjects(User $user): bool
    {
        if (!$user->current_tenant_id) {
            return false;
        }

        $role = $user->getRoleInTenant($user->currentTenant);
        
        return in_array($role, ['owner', 'admin', 'manager']);
    }
}
