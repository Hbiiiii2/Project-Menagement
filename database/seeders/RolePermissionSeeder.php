<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // Project permissions
            'view projects',
            'create projects',
            'edit projects',
            'delete projects',
            'manage project members',
            
            // Task permissions
            'view tasks',
            'create tasks',
            'edit tasks',
            'delete tasks',
            'assign tasks',
            
            // Tenant/Organization permissions
            'view organizations',
            'create organizations',
            'edit organizations',
            'delete organizations',
            'manage organization members',
            
            // User permissions
            'view users',
            'create users',
            'edit users',
            'delete users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $roles = [
            'owner' => [
                'view projects', 'create projects', 'edit projects', 'delete projects', 'manage project members',
                'view tasks', 'create tasks', 'edit tasks', 'delete tasks', 'assign tasks',
                'view organizations', 'create organizations', 'edit organizations', 'delete organizations', 'manage organization members',
                'view users', 'create users', 'edit users', 'delete users',
            ],
            'admin' => [
                'view projects', 'create projects', 'edit projects', 'delete projects', 'manage project members',
                'view tasks', 'create tasks', 'edit tasks', 'delete tasks', 'assign tasks',
                'view organizations', 'edit organizations', 'manage organization members',
                'view users', 'create users', 'edit users',
            ],
            'manager' => [
                'view projects', 'create projects', 'edit projects', 'manage project members',
                'view tasks', 'create tasks', 'edit tasks', 'assign tasks',
                'view organizations',
                'view users',
            ],
            'member' => [
                'view projects',
                'view tasks', 'create tasks', 'edit tasks',
            ],
        ];

        foreach ($roles as $roleName => $rolePermissions) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            $role->syncPermissions($rolePermissions);
        }
    }
}
