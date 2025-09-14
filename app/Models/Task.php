<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;
use App\Models\Concerns\BelongsToTenant;

class Task extends Model
{
    use HasFactory, LogsActivity, BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'project_id',
        'sprint_id',
        'assignee_id',
        'parent_id',
        'title',
        'description',
        'status',
        'priority',
        'due_date',
        'order',
        'estimated_hours',
        'actual_hours',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'priority', 'due_date', 'assignee_id'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function sprint(): BelongsTo
    {
        return $this->belongsTo(Sprint::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_id')->orderBy('order');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

    public function checklists(): HasMany
    {
        return $this->hasMany(Checklist::class);
    }

    public function labels(): BelongsToMany
    {
        return $this->belongsToMany(TaskLabel::class, 'label_task', 'task_id', 'label_id');
    }

    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject');
    }

    public function isOverdue(): bool
    {
        return $this->due_date && $this->due_date < now() && $this->status !== 'done';
    }

    public function getProgressPercentage(): int
    {
        if ($this->checklists()->count() === 0) {
            return $this->status === 'done' ? 100 : 0;
        }

        $completedItems = $this->checklists()
            ->withCount(['items as completed_items_count' => function ($query) {
                $query->where('done', true);
            }])
            ->get()
            ->sum('completed_items_count');

        $totalItems = $this->checklists()
            ->withCount('items')
            ->get()
            ->sum('items_count');

        return $totalItems > 0 ? (int) round(($completedItems / $totalItems) * 100) : 0;
    }
}
