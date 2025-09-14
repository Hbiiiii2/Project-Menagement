<?php

use App\Models\User;
use App\Models\Tenant;
use App\Models\Project;
use App\Models\Task;

test('tenant scope filters data correctly', function () {
    // Create two tenants
    $tenant1 = Tenant::factory()->create(['name' => 'Company A']);
    $tenant2 = Tenant::factory()->create(['name' => 'Company B']);
    
    // Create users for each tenant
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    
    $user1->tenants()->attach($tenant1->id, ['role' => 'owner']);
    $user2->tenants()->attach($tenant2->id, ['role' => 'owner']);
    
    // Create projects for each tenant
    $project1 = Project::factory()->create(['tenant_id' => $tenant1->id, 'owner_id' => $user1->id]);
    $project2 = Project::factory()->create(['tenant_id' => $tenant2->id, 'owner_id' => $user2->id]);
    
    // Create tasks for each project
    $task1 = Task::factory()->create(['tenant_id' => $tenant1->id, 'project_id' => $project1->id]);
    $task2 = Task::factory()->create(['tenant_id' => $tenant2->id, 'project_id' => $project2->id]);
    
    // Test that user1 can only see tenant1's data
    $this->actingAs($user1);
    $user1->switchTenant($tenant1);
    
    expect(Project::count())->toBe(1);
    expect(Task::count())->toBe(1);
    expect(Project::first()->name)->toBe($project1->name);
    expect(Task::first()->title)->toBe($task1->title);
    
    // Test that user2 can only see tenant2's data
    $this->actingAs($user2);
    $user2->switchTenant($tenant2);
    
    expect(Project::count())->toBe(1);
    expect(Task::count())->toBe(1);
    expect(Project::first()->name)->toBe($project2->name);
    expect(Task::first()->title)->toBe($task2->title);
});

test('tenant middleware resolves tenant from subdomain', function () {
    $tenant = Tenant::factory()->create(['slug' => 'acme-corp']);
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    
    $this->actingAs($user);
    
    $response = $this->get('/api/projects', [
        'Host' => 'acme-corp.app.local'
    ]);
    
    $response->assertStatus(200);
});

test('tenant middleware resolves tenant from header', function () {
    $tenant = Tenant::factory()->create(['slug' => 'acme-corp']);
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    
    $this->actingAs($user);
    
    $response = $this->get('/api/projects', [
        'X-Tenant' => 'acme-corp'
    ]);
    
    $response->assertStatus(200);
});

test('tenant middleware rejects unauthorized tenant access', function () {
    $tenant = Tenant::factory()->create(['slug' => 'acme-corp']);
    $user = User::factory()->create();
    // User is not a member of the tenant
    
    $this->actingAs($user);
    
    $response = $this->get('/api/projects', [
        'X-Tenant' => 'acme-corp'
    ]);
    
    $response->assertStatus(403);
});
