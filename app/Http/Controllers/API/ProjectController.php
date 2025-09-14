<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Project::class);

        $status = $request->get('status');
        $search = $request->get('search');

        $query = Project::with(['owner', 'members'])
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($search, fn($q) => $q->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
            }))
            ->orderBy('created_at', 'desc');

        $projects = $query->paginate(20);

        return response()->json($projects);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'nullable|string|max:8|unique:projects,code',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'settings' => 'nullable|array',
        ]);

        $validated['tenant_id'] = auth()->user()->current_tenant_id;
        $validated['owner_id'] = auth()->id();

        // Generate code if not provided
        if (empty($validated['code'])) {
            $validated['code'] = strtoupper(Str::limit($validated['name'], 8, ''));
            
            // Ensure uniqueness
            $counter = 1;
            $originalCode = $validated['code'];
            while (Project::where('code', $validated['code'])->exists()) {
                $validated['code'] = $originalCode . $counter;
                $counter++;
            }
        }

        $project = Project::create($validated);

        // Add owner as project member
        $project->members()->attach(auth()->id(), ['role' => 'owner']);

        $project->load(['owner', 'members']);

        return response()->json($project, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $project->load([
            'owner',
            'members',
            'sprints',
            'tasks.assignee',
            'tasks.labels'
        ]);

        // Add task counts by status
        $project->task_counts = $project->tasks()
            ->selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        return response()->json($project);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'code' => 'sometimes|string|max:8|unique:projects,code,' . $project->id,
            'description' => 'nullable|string',
            'status' => 'sometimes|in:active,archived',
            'start_date' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:start_date',
            'settings' => 'nullable|array',
        ]);

        $project->update($validated);

        $project->load(['owner', 'members']);

        return response()->json($project);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        $project->delete();

        return response()->json(null, 204);
    }

    /**
     * Get project members
     */
    public function members(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $members = $project->members()->withPivot('role')->get();

        return response()->json($members);
    }

    /**
     * Add member to project
     */
    public function addMember(Request $request, Project $project): JsonResponse
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'role' => 'required|in:admin,manager,member,viewer',
        ]);

        // Find user by email
        $user = User::where('email', $validated['email'])->first();
        
        // Check if user belongs to the same tenant
        if (!$user->tenants()->where('tenant_id', $project->tenant_id)->exists()) {
            return response()->json(['message' => 'User does not belong to this tenant'], 422);
        }

        // Check if user is already a member
        if ($project->members()->where('user_id', $user->id)->exists()) {
            return response()->json(['message' => 'User is already a member of this project'], 422);
        }

        $project->members()->attach($user->id, ['role' => $validated['role']]);

        $member = $project->members()->where('user_id', $user->id)->first();

        return response()->json($member, 201);
    }

    /**
     * Remove member from project
     */
    public function removeMember(Project $project, User $user): JsonResponse
    {
        $this->authorize('manageMembers', $project);

        // Don't allow removing the owner
        if ($project->owner_id === $user->id) {
            return response()->json(['message' => 'Cannot remove project owner'], 422);
        }

        $project->members()->detach($user->id);

        return response()->json(null, 204);
    }

    /**
     * Update member role
     */
    public function updateMemberRole(Request $request, Project $project, User $user): JsonResponse
    {
        $this->authorize('manageMembers', $project);

        $validated = $request->validate([
            'role' => 'required|in:admin,manager,member,viewer',
        ]);

        // Don't allow changing owner role
        if ($project->owner_id === $user->id) {
            return response()->json(['message' => 'Cannot change owner role'], 422);
        }

        $project->members()->updateExistingPivot($user->id, [
            'role' => $validated['role']
        ]);

        $member = $project->members()->where('user_id', $user->id)->first();

        return response()->json($member);
    }
}
