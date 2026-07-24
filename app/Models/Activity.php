<?php
// app/Models/Activity.php
declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

final class Activity extends BaseModel
{
    // Sin SoftDeletes — el log de actividad es inmutable
    use HasUuid;

    protected $fillable = [
        'team_id',
        'causer_id',       // quién hizo la acción
        'subject_type',    // 'App\Models\Project' o 'App\Models\Task'
        'subject_id',      // el ID del registro
        'event',           // 'created', 'updated', 'archived'
        'properties',      // JSON con los cambios
    ];

    protected function casts(): array
    {
        return [
            'created_at'  => 'immutable_datetime',
            'updated_at'  => 'immutable_datetime',
            'properties'  => 'array',  // JSON auto-decoded
        ];
    }

    // MorphTo: desde Activity hacia el modelo que sea
    public function subject(): MorphTo
    {
        return $this->morphTo();
        // Laravel usa subject_type y subject_id automáticamente
        // porque el método se llama 'subject'
    }

    public function causer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'causer_id');
    }
}
