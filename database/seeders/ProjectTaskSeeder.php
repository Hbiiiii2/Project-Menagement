<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\Sprint;
use App\Models\TaskLabel;

class ProjectTaskSeeder extends Seeder
{
    public function run()
    {
        $user = User::where('email', 'admin@projectmanagement.com')->first();
        if (!$user) {
            $this->command->info('Admin user not found. Please run UserSeeder first.');
            return;
        }

        $tenant = $user->currentTenant;
        if (!$tenant) {
            $this->command->info('Tenant not found. Please run UserSeeder first.');
            return;
        }

        // Create sample project
        $project = Project::firstOrCreate([
            'code' => 'SAMPLE'
        ], [
            'tenant_id' => $tenant->id,
            'owner_id' => $user->id,
            'name' => 'Sample Project Management System',
            'description' => 'A comprehensive project management system with task tracking, team collaboration, and sprint management features.',
            'status' => 'active',
            'start_date' => now()->subDays(30),
            'due_date' => now()->addDays(60),
        ]);

        // Add user as project member if not already a member
        if (!$project->members()->where('user_id', $user->id)->exists()) {
            $project->members()->attach($user->id, ['role' => 'owner']);
        }

        // Create sample sprints
        $sprint1 = Sprint::create([
            'project_id' => $project->id,
            'name' => 'Sprint 1 - Foundation',
            'start_date' => now()->subDays(20),
            'end_date' => now()->subDays(6),
            'goal' => 'Set up basic project structure and user management',
            'status' => 'completed',
        ]);

        $sprint2 = Sprint::create([
            'project_id' => $project->id,
            'name' => 'Sprint 2 - Core Features',
            'start_date' => now()->subDays(5),
            'end_date' => now()->addDays(9),
            'goal' => 'Implement task management and project features',
            'status' => 'active',
        ]);

        $sprint3 = Sprint::create([
            'project_id' => $project->id,
            'name' => 'Sprint 3 - Advanced Features',
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(24),
            'goal' => 'Add reporting, analytics, and advanced collaboration features',
            'status' => 'planning',
        ]);

        // Create sample task labels
        $labels = [
            ['name' => 'Bug', 'color' => '#dc3545'],
            ['name' => 'Feature', 'color' => '#28a745'],
            ['name' => 'Enhancement', 'color' => '#17a2b8'],
            ['name' => 'Documentation', 'color' => '#6c757d'],
            ['name' => 'High Priority', 'color' => '#fd7e14'],
        ];

        foreach ($labels as $labelData) {
            TaskLabel::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $labelData['name'],
            ], [
                'color' => $labelData['color'],
            ]);
        }

        // Create sample tasks
        $tasks = [
            [
                'title' => 'Set up database schema',
                'description' => 'Create all necessary database tables and relationships for the project management system.',
                'status' => 'done',
                'priority' => 'high',
                'due_date' => now()->subDays(15),
                'sprint_id' => $sprint1->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Implement user authentication',
                'description' => 'Set up login, registration, and password reset functionality.',
                'status' => 'done',
                'priority' => 'high',
                'due_date' => now()->subDays(12),
                'sprint_id' => $sprint1->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Create project CRUD operations',
                'description' => 'Implement create, read, update, and delete operations for projects.',
                'status' => 'done',
                'priority' => 'medium',
                'due_date' => now()->subDays(8),
                'sprint_id' => $sprint1->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Design task management interface',
                'description' => 'Create user interface for task creation, editing, and status management.',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(3),
                'sprint_id' => $sprint2->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Implement Kanban board',
                'description' => 'Create drag-and-drop Kanban board for task management.',
                'status' => 'in_progress',
                'priority' => 'high',
                'due_date' => now()->addDays(5),
                'sprint_id' => $sprint2->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Add task comments system',
                'description' => 'Implement commenting system for tasks to enable team collaboration.',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => now()->addDays(7),
                'sprint_id' => $sprint2->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Create project dashboard',
                'description' => 'Build comprehensive dashboard showing project statistics and recent activities.',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => now()->addDays(10),
                'sprint_id' => $sprint2->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Implement file attachments',
                'description' => 'Add ability to attach files to tasks and projects.',
                'status' => 'todo',
                'priority' => 'low',
                'due_date' => now()->addDays(15),
                'sprint_id' => $sprint3->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Add project reporting',
                'description' => 'Create reports for project progress, team productivity, and task completion.',
                'status' => 'todo',
                'priority' => 'low',
                'due_date' => now()->addDays(20),
                'sprint_id' => $sprint3->id,
                'assignee_id' => $user->id,
            ],
            [
                'title' => 'Implement notifications',
                'description' => 'Add email and in-app notifications for task updates and project changes.',
                'status' => 'todo',
                'priority' => 'medium',
                'due_date' => now()->addDays(25),
                'sprint_id' => $sprint3->id,
                'assignee_id' => $user->id,
            ],
        ];

        foreach ($tasks as $taskData) {
            $task = Task::create([
                'tenant_id' => $tenant->id,
                'project_id' => $project->id,
                'sprint_id' => $taskData['sprint_id'],
                'assignee_id' => $taskData['assignee_id'],
                'title' => $taskData['title'],
                'description' => $taskData['description'],
                'status' => $taskData['status'],
                'priority' => $taskData['priority'],
                'due_date' => $taskData['due_date'],
                'order' => rand(1, 100),
            ]);

            // Assign some labels to tasks
            if (in_array($taskData['title'], ['Set up database schema', 'Implement user authentication'])) {
                $featureLabel = TaskLabel::where('name', 'Feature')->first();
                if ($featureLabel) {
                    $task->labels()->attach($featureLabel->id);
                }
            }
            if (in_array($taskData['title'], ['Design task management interface', 'Implement Kanban board'])) {
                $priorityLabel = TaskLabel::where('name', 'High Priority')->first();
                if ($priorityLabel) {
                    $task->labels()->attach($priorityLabel->id);
                }
            }
        }

        $this->command->info('Sample project, sprints, and tasks created successfully!');
        $this->command->info("Project ID: {$project->id}");
        $this->command->info("Project URL: /projects/{$project->id}");
    }
}
