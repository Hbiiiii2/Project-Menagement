<?php

use App\Models\User;
use App\Models\Tenant;
use App\Models\Project;
use App\Models\Task;

test('project owner can manage project', function () {
    $tenant = Tenant::factory()->create();
    $owner = User::factory()->create();
    $owner->tenants()->attach($tenant->id, ['role' => 'owner']);
    $owner->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $owner->id]);
    
    $this->actingAs($owner);
    
    // Test project update
    $response = $this->putJson("/api/projects/{$project->id}", [
        'name' => 'Updated Project Name',
        'code' => $project->code,
        'status' => 'active'
    ]);
    
    $response->assertStatus(200);
    
    // Test project deletion
    $response = $this->deleteJson("/api/projects/{$project->id}");
    $response->assertStatus(204);
    
    expect(Project::count())->toBe(0);
});

test('project member can view but not delete project', function () {
    $tenant = Tenant::factory()->create();
    $owner = User::factory()->create();
    $member = User::factory()->create();
    
    $owner->tenants()->attach($tenant->id, ['role' => 'owner']);
    $member->tenants()->attach($tenant->id, ['role' => 'member']);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $owner->id]);
    $project->members()->attach($member->id, ['role' => 'member']);
    
    $this->actingAs($member);
    $member->switchTenant($tenant);
    
    // Test project view
    $response = $this->getJson("/api/projects/{$project->id}");
    $response->assertStatus(200);
    
    // Test project update (should fail)
    $response = $this->putJson("/api/projects/{$project->id}", [
        'name' => 'Updated Project Name',
        'code' => $project->code,
        'status' => 'active'
    ]);
    
    $response->assertStatus(403);
    
    // Test project deletion (should fail)
    $response = $this->deleteJson("/api/projects/{$project->id}");
    $response->assertStatus(403);
});

test('task permissions work correctly', function () {
    $tenant = Tenant::factory()->create();
    $owner = User::factory()->create();
    $member = User::factory()->create();
    
    $owner->tenants()->attach($tenant->id, ['role' => 'owner']);
    $member->tenants()->attach($tenant->id, ['role' => 'member']);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $owner->id]);
    $project->members()->attach($member->id, ['role' => 'member']);
    
    $task = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'assignee_id' => $member->id
    ]);
    
    // Test member can view task
    $this->actingAs($member);
    $member->switchTenant($tenant);
    
    $response = $this->getJson("/api/tasks/{$task->id}");
    $response->assertStatus(200);
    
    // Test member can update task
    $response = $this->putJson("/api/tasks/{$task->id}", [
        'title' => 'Updated Task Title',
        'description' => 'Updated description'
    ]);
    
    $response->assertStatus(200);
    
    // Test member can create task
    $response = $this->postJson('/api/tasks', [
        'project_id' => $project->id,
        'title' => 'New Task',
        'description' => 'Task description',
        'status' => 'todo',
        'priority' => 'medium'
    ]);
    
    $response->assertStatus(201);
});

test('tenant owner can manage tenant', function () {
    $tenant = Tenant::factory()->create();
    $owner = User::factory()->create();
    $owner->tenants()->attach($tenant->id, ['role' => 'owner']);
    
    $this->actingAs($owner);
    
    // Test tenant update
    $response = $this->putJson("/api/tenants/{$tenant->id}", [
        'name' => 'Updated Tenant Name',
        'slug' => $tenant->slug,
        'plan' => 'pro'
    ]);
    
    $response->assertStatus(200);
    
    // Test tenant deletion
    $response = $this->deleteJson("/api/tenants/{$tenant->id}");
    $response->assertStatus(204);
    
    expect(Tenant::count())->toBe(0);
});

test('tenant admin cannot delete tenant', function () {
    $tenant = Tenant::factory()->create();
    $admin = User::factory()->create();
    $admin->tenants()->attach($tenant->id, ['role' => 'admin']);
    
    $this->actingAs($admin);
    
    // Test tenant deletion (should fail)
    $response = $this->deleteJson("/api/tenants/{$tenant->id}");
    $response->assertStatus(403);
});
