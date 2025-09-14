<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Task;
use App\Models\Project;
use App\Events\TaskCreated;
use App\Events\TaskMoved;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Task::class);

        $projectId = $request->get('project_id');
        $status = $request->get('status');
        $assigneeId = $request->get('assignee_id');

        $query = Task::with(['assignee', 'labels', 'checklists.items'])
            ->when($projectId, fn($q) => $q->where('project_id', $projectId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($assigneeId, fn($q) => $q->where('assignee_id', $assigneeId))
            ->orderBy('order');

        $tasks = $query->paginate(50);

        return response()->json($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Task::class);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,blocked,review,done',
            'priority' => 'in:low,medium,high,urgent',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'labels' => 'array',
            'labels.*' => 'exists:task_labels,id',
        ]);

        $validated['tenant_id'] = auth()->user()->current_tenant_id;
        $validated['order'] = Task::where('project_id', $validated['project_id'])
            ->where('status', $validated['status'] ?? 'todo')
            ->max('order') + 1;

        $task = Task::create($validated);

        if (isset($validated['labels'])) {
            $task->labels()->attach($validated['labels']);
        }

        $task->load(['assignee', 'labels', 'project']);

        event(new TaskCreated($task));

        return response()->json($task, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        $task->load([
            'assignee',
            'labels',
            'comments.user',
            'attachments',
            'checklists.items',
            'project'
        ]);

        return response()->json($task);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): JsonResponse
    {
        $this->authorize('update', $task);

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'sometimes|in:todo,in_progress,blocked,review,done',
            'priority' => 'sometimes|in:low,medium,high,urgent',
            'assignee_id' => 'nullable|exists:users,id',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0',
            'actual_hours' => 'nullable|numeric|min:0',
            'labels' => 'array',
            'labels.*' => 'exists:task_labels,id',
        ]);

        $oldStatus = $task->status;
        $oldOrder = $task->order;

        $task->update($validated);

        if (isset($validated['labels'])) {
            $task->labels()->sync($validated['labels']);
        }

        // Fire event if status changed
        if (isset($validated['status']) && $validated['status'] !== $oldStatus) {
            event(new TaskMoved($task, $oldStatus, $validated['status'], $oldOrder, $task->order));
        }

        $task->load(['assignee', 'labels']);

        return response()->json($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $task->delete();

        return response()->json(null, 204);
    }

    /**
     * Move task to different status/position
     */
    public function move(Request $request, Task $task): JsonResponse
    {
        $this->authorize('move', $task);

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,blocked,review,done',
            'order' => 'required|integer|min:0',
        ]);

        $oldStatus = $task->status;
        $oldOrder = $task->order;

        DB::transaction(function () use ($task, $validated, $oldStatus, $oldOrder) {
            // Update other tasks' order in the same status
            if ($validated['status'] === $oldStatus) {
                // Moving within same status
                if ($validated['order'] > $oldOrder) {
                    Task::where('project_id', $task->project_id)
                        ->where('status', $validated['status'])
                        ->where('order', '>', $oldOrder)
                        ->where('order', '<=', $validated['order'])
                        ->decrement('order');
                } else {
                    Task::where('project_id', $task->project_id)
                        ->where('status', $validated['status'])
                        ->where('order', '>=', $validated['order'])
                        ->where('order', '<', $oldOrder)
                        ->increment('order');
                }
            } else {
                // Moving to different status
                Task::where('project_id', $task->project_id)
                    ->where('status', $oldStatus)
                    ->where('order', '>', $oldOrder)
                    ->decrement('order');

                Task::where('project_id', $task->project_id)
                    ->where('status', $validated['status'])
                    ->where('order', '>=', $validated['order'])
                    ->increment('order');
            }

            $task->update($validated);
        });

        event(new TaskMoved($task, $oldStatus, $validated['status'], $oldOrder, $validated['order']));

        return response()->json($task);
    }

    /**
     * Get Kanban board data for a project
     */
    public function kanban(Request $request, Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        $cacheKey = "kanban_board:{$project->id}";
        
        return Cache::remember($cacheKey, 300, function () use ($project) {
            $statuses = ['todo', 'in_progress', 'blocked', 'review', 'done'];
            $kanbanData = [];

            foreach ($statuses as $status) {
                $kanbanData[$status] = Task::where('project_id', $project->id)
                    ->where('status', $status)
                    ->with(['assignee', 'labels'])
                    ->orderBy('order')
                    ->get();
            }

            return $kanbanData;
        });
    }
}
