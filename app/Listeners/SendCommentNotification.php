<?php

namespace App\Listeners;

use App\Events\CommentPosted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Notification;

class SendCommentNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(CommentPosted $event): void
    {
        $comment = $event->comment;
        $task = $comment->task;
        
        // Get users to notify (project members, task assignee, task creator)
        $users = collect();
        
        // Add project members
        $users = $users->merge($task->project->members);
        
        // Add task assignee if different from commenter
        if ($task->assignee_id && $task->assignee_id !== $comment->user_id) {
            $users->push($task->assignee);
        }
        
        // Add task creator if different from commenter
        if ($task->project->owner_id !== $comment->user_id) {
            $users->push($task->project->owner);
        }
        
        // Remove duplicates and the commenter
        $users = $users->unique('id')->reject(function ($user) use ($comment) {
            return $user->id === $comment->user_id;
        });

        if ($users->isNotEmpty()) {
            Notification::send($users, new \App\Notifications\CommentPosted($comment));
        }
    }
}
