<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        
        $projects = Project::where('tenant_id', $user->current_tenant_id)
            ->with(['owner', 'members'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load([
            'owner',
            'members',
            'sprints',
            'tasks.assignee',
            'tasks.labels'
        ]);

        // Get task counts by status
        $taskCounts = $project->tasks()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('projects.show', compact('project', 'taskCounts'));
    }

    public function board(Project $project)
    {
        $this->authorize('view', $project);

        $project->load(['owner', 'members']);

        // Get all users in the tenant for assignment dropdown
        $users = User::whereHas('tenants', function ($query) use ($project) {
            $query->where('tenant_id', $project->tenant_id);
        })->get();

        return view('projects.board', compact('project', 'users'));
    }

    public function create()
    {
        $this->authorize('create', Project::class);

        return view('projects.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:8|unique:projects,code',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $validated['tenant_id'] = auth()->user()->current_tenant_id;
        $validated['owner_id'] = auth()->id();

        $project = Project::create($validated);

        // Add owner as project member
        $project->members()->attach(auth()->id(), ['role' => 'owner']);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:8|unique:projects,code,' . $project->id,
            'description' => 'nullable|string',
            'status' => 'required|in:active,archived',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
