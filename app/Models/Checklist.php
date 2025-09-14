<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

class Checklist extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'task_id',
        'title',
        'order',
    ];

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'order'])
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs();
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(ChecklistItem::class)->orderBy('order');
    }

    public function getProgressPercentage(): int
    {
        $totalItems = $this->items()->count();
        if ($totalItems === 0) {
            return 0;
        }

        $completedItems = $this->items()->where('done', true)->count();
        return (int) round(($completedItems / $totalItems) * 100);
    }
}
