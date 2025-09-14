<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        if (!$user->current_tenant_id) {
            return view('dashboard.no-tenant');
        }

        $tenant = $user->currentTenant;
        
        // Get dashboard statistics
        $projectsCount = Project::where('tenant_id', $user->current_tenant_id)->count();
        $newProjectsThisMonth = Project::where('tenant_id', $user->current_tenant_id)
            ->whereMonth('created_at', now()->month)
            ->count();
            
        $activeTasksCount = Task::where('tenant_id', $user->current_tenant_id)
            ->where('status', '!=', 'done')
            ->count();
        $completedTasksToday = Task::where('tenant_id', $user->current_tenant_id)
            ->where('status', 'done')
            ->whereDate('updated_at', today())
            ->count();
            
        $teamMembersCount = $user->tenants()->where('tenant_id', $user->current_tenant_id)->count();
        $newMembersThisWeek = 0; // This would need to be calculated based on your business logic
        
        $completedTasksCount = Task::where('tenant_id', $user->current_tenant_id)
            ->where('status', 'done')
            ->count();
        $totalTasks = Task::where('tenant_id', $user->current_tenant_id)->count();
        $completionRate = $totalTasks > 0 ? round(($completedTasksCount / $totalTasks) * 100) : 0;
        
        // Get recent projects
        $recentProjects = Project::where('tenant_id', $user->current_tenant_id)
            ->with(['owner', 'members'])
            ->orderBy('updated_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentProjectsCount = $recentProjects->count();
        
        // Get recent activities (simplified for now)
        $recentActivities = collect([
            (object) [
                'title' => 'New project created',
                'icon' => 'plus',
                'color' => 'success',
                'created_at' => now()->subHours(2)
            ],
            (object) [
                'title' => 'Task completed',
                'icon' => 'check',
                'color' => 'info',
                'created_at' => now()->subHours(5)
            ],
            (object) [
                'title' => 'Team member added',
                'icon' => 'user-plus',
                'color' => 'warning',
                'created_at' => now()->subDays(1)
            ]
        ]);

        return view('dashboard', compact(
            'tenant',
            'projectsCount',
            'newProjectsThisMonth',
            'activeTasksCount',
            'completedTasksToday',
            'teamMembersCount',
            'newMembersThisWeek',
            'completedTasksCount',
            'completionRate',
            'recentProjects',
            'recentProjectsCount',
            'recentActivities'
        ));
    }

    public function noTenant()
    {
        return view('dashboard.no-tenant');
    }
}
