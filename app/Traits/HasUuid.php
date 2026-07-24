<?php
// app/Traits/HasUuid.php
declare(strict_types=1);

namespace App\Traits;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

trait HasUuid
{
    public static function bootHasUuid(): void
    {
        // boot{TraitName} se llama automáticamente por Laravel
        // cuando el modelo que usa este trait hace boot()
        static::creating(function (Model $model): void {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    // Permite buscar por UUID con sintaxis limpia
    // Uso: Project::findByUuid('abc-123') ?? abort(404)
    public static function findByUuid(string $uuid): ?static
    {
        return static::query()->where('uuid', $uuid)->first();
    }

    public static function findByUuidOrFail(string $uuid): static
    {
        return static::query()->where('uuid', $uuid)->firstOrFail();
    }

    // Route model binding por UUID en vez de ID
    // Registrar en RouteServiceProvider o en el modelo:
    // Route::get('/projects/{project:uuid}', ...)
    public function getRouteKeyName(): string
    {
        return 'uuid';
    }
}
