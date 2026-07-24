<?php
// app/Models/Task.php
declare(strict_types=1);

namespace App\Models;

use App\Enums\TaskStatus;
use App\Enums\TaskPriority;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Task extends BaseModel
{
    protected $fillable = [
        'project_id',
        'parent_id',      // para subtareas
        'assignee_id',
        'title',
        'description',
        'status',
        'priority',
        'position',
        'due_date',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            ...parent::casts(),
            'status'       => TaskStatus::class,
            'priority'     => TaskPriority::class,
            'due_date'     => 'immutable_date',
            'completed_at' => 'immutable_datetime',
            'position'     => 'integer',
        ];
    }

    // Relación padre → hijo para subtareas (self-referential)
    public function subtasks(): HasMany
    {
        return $this->hasMany(Task::class, 'parent_id')
                    ->orderBy('position');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Task::class, 'parent_id');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    // Muchos a muchos: tags de una tarea
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'task_tags')
                    ->withTimestamps()
                    ->withPivot('added_by');
                    // withPivot incluye columnas extra de la tabla pivote
    }
}
