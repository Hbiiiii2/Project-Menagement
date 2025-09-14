<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class TenantPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Users can see tenants they belong to
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Tenant $tenant): bool
    {
        return $user->tenants()->where('tenant_id', $tenant->id)->exists();
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true; // Any authenticated user can create a tenant
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Tenant $tenant): bool
    {
        $role = $user->getRoleInTenant($tenant);
        return in_array($role, ['owner', 'admin']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Tenant $tenant): bool
    {
        $role = $user->getRoleInTenant($tenant);
        return $role === 'owner';
    }

    /**
     * Determine whether the user can manage tenant members.
     */
    public function manageMembers(User $user, Tenant $tenant): bool
    {
        $role = $user->getRoleInTenant($tenant);
        return in_array($role, ['owner', 'admin']);
    }

    /**
     * Determine whether the user can switch to this tenant.
     */
    public function switch(User $user, Tenant $tenant): bool
    {
        return $user->tenants()->where('tenant_id', $tenant->id)->exists();
    }
}
