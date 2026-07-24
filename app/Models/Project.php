<?php
// app/Models/Project.php
declare(strict_types=1);

namespace App\Models;

use App\Enums\ProjectStatus;
use App\Traits\HasAuditLog;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

// Laravel 11: observers se declaran con atributo PHP en vez de
// registrarlos en un provider. Más explícito, menos magia.
#[ObservedBy(ProjectObserver::class)]
final class Project extends BaseModel
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'team_id',
        'owner_id',
        'status',
        'color',
        'due_date',
    ];

    protected function casts(): array
    {
        return [
            ...parent::casts(),              // hereda immutable_datetime
            'status'   => ProjectStatus::class, // cast directo a Enum
            'due_date' => 'immutable_date',
        ];
    }

    // ─── Relaciones ──────────────────────────────────────────────────

    public function team(): BelongsTo
    {
        return $this->belongsTo(Team::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class)->orderBy('position');
    }

    public function members(): HasMany
    {
        return $this->hasMany(ProjectMember::class);
    }

    // Polimórfica — la vemos a detalle más abajo
    public function activities(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')
                    ->orderByDesc('created_at');
    }

    public function latestActivity(): MorphMany
    {
        return $this->morphMany(Activity::class, 'subject')
                    ->orderByDesc('created_at')
                    ->limit(1);
    }

    // ─── Scopes ──────────────────────────────────────────────────────

    public function scopeActive(Builder $query): void
    {
        $query->where('status', ProjectStatus::Active);
    }

    public function scopeForTeam(Builder $query, int $teamId): void
    {
        $query->where('team_id', $teamId);
    }

    public function scopeOwnedBy(Builder $query, int $userId): void
    {
        $query->where('owner_id', $userId);
    }

    public function scopeOverdue(Builder $query): void
    {
        $query->whereNotNull('due_date')
              ->where('due_date', '<', now())
              ->where('status', '!=', ProjectStatus::Archived);
    }

    public function scopeWithTaskStats(Builder $query): void
    {
        $query->withCount([
            'tasks',
            'tasks as completed_tasks_count' => fn(Builder $q) =>
                $q->where('status', 'completed'),
        ]);
    }

    // ─── Accessors ───────────────────────────────────────────────────

    // Nueva sintaxis de Laravel 9+ con Attribute::make()
    // Más explícita que los métodos getMagicAttribute()

    protected function progressPercentage(): Attribute
    {
        return Attribute::make(
            // get: se ejecuta al leer $project->progress_percentage
            // Requiere que hayas cargado withTaskStats() scope primero
            get: function (): int {
                $total = $this->tasks_count ?? 0;

                if ($total === 0) {
                    return 0;
                }

                return (int) round(
                    ($this->completed_tasks_count / $total) * 100
                );
            },
        );
    }

    protected function isOverdue(): Attribute
    {
        return Attribute::make(
            get: fn(): bool =>
                $this->due_date !== null
                && $this->due_date->isPast()
                && $this->status !== ProjectStatus::Archived,
        );
    }

    protected function statusLabel(): Attribute
    {
        return Attribute::make(
            // Como status ya es un Enum gracias al cast,
            // podemos llamar métodos del Enum directamente
            get: fn(): string => $this->status->label(),
        );
    }

    // ─── Mutators ────────────────────────────────────────────────────

    protected function name(): Attribute
    {
        return Attribute::make(
            // get: normaliza al leer — siempre Title Case
            get: fn(string $value): string => mb_convert_case($value, MB_CASE_TITLE, 'UTF-8'),

            // set: sanitiza al guardar — trim y sin tags HTML
            set: fn(string $value): string => strip_tags(trim($value)),
        );
    }

    protected function color(): Attribute
    {
        return Attribute::make(
            // Normaliza el color a minúsculas al guardar
            set: fn(?string $value): ?string =>
                $value ? strtolower(trim($value)) : null,
        );
    }
}
