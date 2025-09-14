<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TaskPolicy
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
    public function view(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $this->canManageTasks($user);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task) && $this->canManageTasks($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task) && $this->canManageTasks($user);
    }

    /**
     * Determine whether the user can move the task.
     */
    public function move(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task) && $this->canManageTasks($user);
    }

    /**
     * Determine whether the user can assign the task.
     */
    public function assign(User $user, Task $task): bool
    {
        return $this->hasAccessToTask($user, $task) && $this->canManageTasks($user);
    }

    /**
     * Check if user has access to the task's tenant
     */
    private function hasAccessToTask(User $user, Task $task): bool
    {
        return $user->current_tenant_id === $task->tenant_id;
    }

    /**
     * Check if user can manage tasks based on their role
     */
    private function canManageTasks(User $user): bool
    {
        if (!$user->current_tenant_id) {
            return false;
        }

        $role = $user->getRoleInTenant($user->currentTenant);
        
        return in_array($role, ['owner', 'admin', 'manager', 'member']);
    }
}
