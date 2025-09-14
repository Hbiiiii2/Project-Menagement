<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Tenant;
use Spatie\Permission\Models\Role;

class SetupUserRoles extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'setup:user-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup roles for existing users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Setting up roles for existing users...');

        // Get all users
        $users = User::all();
        
        if ($users->isEmpty()) {
            $this->info('No users found.');
            return 0;
        }

        // Get default tenant
        $tenant = Tenant::first();
        if (!$tenant) {
            $this->error('No tenant found. Please create a tenant first.');
            return 1;
        }

        // Get roles
        $ownerRole = Role::where('name', 'owner')->first();
        $managerRole = Role::where('name', 'manager')->first();

        if (!$ownerRole || !$managerRole) {
            $this->error('Roles not found. Please run the seeder first.');
            return 1;
        }

        foreach ($users as $user) {
            // Check if user already has a role
            if ($user->roles->isEmpty()) {
                // Assign manager role by default
                $user->assignRole($managerRole);
                
                // Assign to tenant
                $user->tenants()->syncWithoutDetaching([
                    $tenant->id => ['role' => 'manager']
                ]);

                // Set current tenant if not set
                if (!$user->current_tenant_id) {
                    $user->update(['current_tenant_id' => $tenant->id]);
                }

                $this->info("Assigned 'manager' role to user: {$user->email}");
            } else {
                $this->info("User {$user->email} already has roles: " . $user->roles->pluck('name')->join(', '));
            }
        }

        $this->info('User roles setup completed!');
        return 0;
    }
}
