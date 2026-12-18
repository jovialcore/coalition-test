<?php

namespace App\Models;

use Database\Factories\TaskFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['project_id', 'name', 'priority'])]
class Task extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::creating(function (Task $task) {
            $task->priority ??= static::where('project_id', $task->project_id)->max('priority') + 1;
        });

        static::deleted(function (Task $task) {
            static::where('project_id', $task->project_id)
                ->where('priority', '>', $task->priority)
                ->decrement('priority');
        });
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    protected function casts(): array
    {
        return [
            'priority' => 'integer',
        ];
    }
}
