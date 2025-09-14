<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Tenant;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create a default tenant/organization
        $tenant = Tenant::firstOrCreate([
            'name' => 'Default Organization',
            'slug' => 'default-org',
        ], [
            'plan' => 'free',
            'settings' => json_encode(['description' => 'Default organization for testing']),
        ]);

        // Create admin user
        $admin = User::firstOrCreate([
            'email' => 'admin@projectmanagement.com'
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'current_tenant_id' => $tenant->id,
        ]);

        // Create regular user
        $user = User::firstOrCreate([
            'email' => 'user@projectmanagement.com'
        ], [
            'name' => 'Regular User',
            'password' => Hash::make('password'),
            'current_tenant_id' => $tenant->id,
        ]);

        // Assign users to tenant with roles
        $admin->tenants()->syncWithoutDetaching([
            $tenant->id => ['role' => 'owner']
        ]);

        $user->tenants()->syncWithoutDetaching([
            $tenant->id => ['role' => 'manager']
        ]);

        // Assign Spatie roles
        $ownerRole = Role::where('name', 'owner')->first();
        $managerRole = Role::where('name', 'manager')->first();

        if ($ownerRole) {
            $admin->assignRole($ownerRole);
        }

        if ($managerRole) {
            $user->assignRole($managerRole);
        }
    }
}
