<?php

use App\Models\User;
use App\Models\Tenant;
use App\Models\Project;
use App\Models\Task;

test('task can be moved between statuses', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    $user->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    $task = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 1
    ]);
    
    $this->actingAs($user);
    
    $response = $this->postJson("/api/tasks/{$task->id}/move", [
        'status' => 'in_progress',
        'order' => 0
    ]);
    
    $response->assertStatus(200);
    
    $task->refresh();
    expect($task->status)->toBe('in_progress');
    expect($task->order)->toBe(0);
});

test('task order is updated when moving within same status', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    $user->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    
    // Create multiple tasks in todo status
    $task1 = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 1
    ]);
    
    $task2 = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 2
    ]);
    
    $task3 = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 3
    ]);
    
    $this->actingAs($user);
    
    // Move task3 to position 1
    $response = $this->postJson("/api/tasks/{$task3->id}/move", [
        'status' => 'todo',
        'order' => 1
    ]);
    
    $response->assertStatus(200);
    
    // Refresh tasks
    $task1->refresh();
    $task2->refresh();
    $task3->refresh();
    
    expect($task1->order)->toBe(2); // Moved down
    expect($task2->order)->toBe(3); // Moved down
    expect($task3->order)->toBe(1); // Moved to position 1
});

test('task move requires proper authorization', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'viewer']); // Viewer role
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    $task = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo'
    ]);
    
    $this->actingAs($user);
    $user->switchTenant($tenant);
    
    $response = $this->postJson("/api/tasks/{$task->id}/move", [
        'status' => 'in_progress',
        'order' => 0
    ]);
    
    $response->assertStatus(403);
});
