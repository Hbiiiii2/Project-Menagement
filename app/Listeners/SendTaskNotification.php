<?php

namespace App\Listeners;

use App\Events\TaskCreated;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendTaskNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(TaskCreated $event): void
    {
        $task = $event->task;
        
        // Get project members who should be notified
        $users = $task->project->members()
            ->where('user_id', '!=', $task->project->owner_id) // Don't notify the creator
            ->get();

        if ($users->isNotEmpty()) {
            // Send notification to project members
            Notification::send($users, new \App\Notifications\TaskCreated($task));
        }

        // If task is assigned to someone, notify them specifically
        if ($task->assignee_id && $task->assignee_id !== $task->project->owner_id) {
            $task->assignee->notify(new \App\Notifications\TaskAssigned($task));
        }
    }
}
