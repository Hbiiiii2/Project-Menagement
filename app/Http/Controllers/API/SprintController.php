<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Sprint;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SprintController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $projectId = $request->get('project_id');
        
        $query = Sprint::with(['project', 'tasks'])
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->orderBy('start_date', 'desc');

        $sprints = $query->paginate(50);

        return response()->json($sprints);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'goal' => 'nullable|string',
            'status' => 'in:planning,active,completed',
        ]);

        // Check if user has access to the project
        $project = Project::findOrFail($validated['project_id']);
        $this->authorize('update', $project);

        $sprint = Sprint::create($validated);
        $sprint->load(['project', 'tasks']);

        return response()->json($sprint, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Sprint $sprint): JsonResponse
    {
        $this->authorize('view', $sprint->project);

        $sprint->load(['project', 'tasks.assignee', 'tasks.labels']);

        return response()->json($sprint);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sprint $sprint): JsonResponse
    {
        $this->authorize('update', $sprint->project);

        $validated = $request->validate([
            'name' => 'sometimes|string|max:255',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date|after_or_equal:start_date',
            'goal' => 'nullable|string',
            'status' => 'sometimes|in:planning,active,completed',
        ]);

        $sprint->update($validated);
        $sprint->load(['project', 'tasks']);

        return response()->json($sprint);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sprint $sprint): JsonResponse
    {
        $this->authorize('update', $sprint->project);

        $sprint->delete();

        return response()->json(null, 204);
    }
}
