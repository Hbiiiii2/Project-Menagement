<?php

use App\Models\User;
use App\Models\Tenant;
use App\Models\Project;
use App\Models\Task;

test('kanban board renders correctly', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    $user->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    
    // Create tasks in different statuses
    $todoTask = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 1
    ]);
    
    $inProgressTask = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'in_progress',
        'order' => 1
    ]);
    
    $doneTask = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'done',
        'order' => 1
    ]);
    
    $this->actingAs($user);
    
    $response = $this->getJson("/api/projects/{$project->id}/kanban");
    
    $response->assertStatus(200);
    
    $data = $response->json();
    
    expect($data)->toHaveKey('todo');
    expect($data)->toHaveKey('in_progress');
    expect($data)->toHaveKey('blocked');
    expect($data)->toHaveKey('review');
    expect($data)->toHaveKey('done');
    
    expect($data['todo'])->toHaveCount(1);
    expect($data['in_progress'])->toHaveCount(1);
    expect($data['done'])->toHaveCount(1);
    expect($data['blocked'])->toHaveCount(0);
    expect($data['review'])->toHaveCount(0);
    
    expect($data['todo'][0]['id'])->toBe($todoTask->id);
    expect($data['in_progress'][0]['id'])->toBe($inProgressTask->id);
    expect($data['done'][0]['id'])->toBe($doneTask->id);
});

test('kanban board respects task order', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    $user->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    
    // Create tasks with specific order
    $task1 = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 2,
        'title' => 'Second Task'
    ]);
    
    $task2 = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'order' => 1,
        'title' => 'First Task'
    ]);
    
    $this->actingAs($user);
    
    $response = $this->getJson("/api/projects/{$project->id}/kanban");
    
    $response->assertStatus(200);
    
    $data = $response->json();
    
    expect($data['todo'])->toHaveCount(2);
    expect($data['todo'][0]['title'])->toBe('First Task'); // order 1
    expect($data['todo'][1]['title'])->toBe('Second Task'); // order 2
});

test('kanban board includes task relationships', function () {
    $tenant = Tenant::factory()->create();
    $user = User::factory()->create();
    $assignee = User::factory()->create();
    
    $user->tenants()->attach($tenant->id, ['role' => 'owner']);
    $assignee->tenants()->attach($tenant->id, ['role' => 'member']);
    
    $user->switchTenant($tenant);
    
    $project = Project::factory()->create(['tenant_id' => $tenant->id, 'owner_id' => $user->id]);
    
    $task = Task::factory()->create([
        'tenant_id' => $tenant->id,
        'project_id' => $project->id,
        'status' => 'todo',
        'assignee_id' => $assignee->id
    ]);
    
    $this->actingAs($user);
    
    $response = $this->getJson("/api/projects/{$project->id}/kanban");
    
    $response->assertStatus(200);
    
    $data = $response->json();
    
    expect($data['todo'][0])->toHaveKey('assignee');
    expect($data['todo'][0]['assignee']['id'])->toBe($assignee->id);
    expect($data['todo'][0]['assignee']['name'])->toBe($assignee->name);
});
