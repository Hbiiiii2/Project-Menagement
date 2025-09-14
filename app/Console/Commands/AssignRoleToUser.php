<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;
use Spatie\Permission\Models\Role;

class AssignRoleToUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'user:assign-role {email} {role=manager} {tenant?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign a role to a user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $email = $this->argument('email');
        $roleName = $this->argument('role');
        $tenantSlug = $this->argument('tenant');

        // Find user
        $user = User::where('email', $email)->first();
        if (!$user) {
            $this->error("User with email {$email} not found.");
            return 1;
        }

        // Find role
        $role = Role::where('name', $roleName)->first();
        if (!$role) {
            $this->error("Role {$roleName} not found.");
            return 1;
        }

        // Find tenant if provided
        $tenant = null;
        if ($tenantSlug) {
            $tenant = Tenant::where('slug', $tenantSlug)->first();
            if (!$tenant) {
                $this->error("Tenant with slug {$tenantSlug} not found.");
                return 1;
            }
        } else {
            // Use default tenant
            $tenant = Tenant::first();
            if (!$tenant) {
                $this->error("No tenant found. Please create a tenant first.");
                return 1;
            }
        }

        // Assign role to user
        $user->assignRole($role);

        // Assign user to tenant with role
        $user->tenants()->syncWithoutDetaching([
            $tenant->id => ['role' => $roleName]
        ]);

        // Set current tenant if not set
        if (!$user->current_tenant_id) {
            $user->update(['current_tenant_id' => $tenant->id]);
        }

        $this->info("Successfully assigned role '{$roleName}' to user '{$email}' in tenant '{$tenant->name}'.");
        return 0;
    }
}
