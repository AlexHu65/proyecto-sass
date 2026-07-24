<?php
// app/Models/BaseModel.php
declare(strict_types=1);

namespace App\Models;

use App\Traits\HasUuid;
use App\Traits\BelongsToTeam;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

abstract class BaseModel extends Model
{
    use HasUuid;        // lo construimos en el M6
    use SoftDeletes;   // soft delete en todos los modelos por defecto

    // Deshabilitar mass assignment en favor de create() explícito
    // Cada modelo declara sus propios $fillable
    protected $guarded = [];

    // Casteo por defecto para todos los modelos
    protected function casts(): array
    {
        return [
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
            'deleted_at' => 'immutable_datetime',
        ];
    }
}
