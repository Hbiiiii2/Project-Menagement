<?php

namespace App\Listeners;

use App\Events\TaskMoved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Cache;

class InvalidateProjectCache implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(TaskMoved $event): void
    {
        $task = $event->task;
        
        // Invalidate project cache tags
        Cache::tags(["project:{$task->project_id}"])->flush();
        
        // Invalidate specific Kanban board cache
        Cache::forget("kanban_board:{$task->project_id}");
        
        // Invalidate task counts cache
        Cache::forget("task_counts:{$task->project_id}");
    }
}
