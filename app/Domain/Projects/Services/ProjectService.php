<?php

declare(strict_types=1);

namespace App\Domain\Projects\Services;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Domain\Projects\DTOs\CreateProjectDTO;
use App\Domain\Projects\DTOs\UpdateProjectDTO;
use App\Exceptions\PlanLimitReachedException;
use App\Exceptions\ProjectNotEditableException;
use App\Domain\Projects\Events\ProjectArchived;
use App\Domain\Projects\Events\ProjectCreated;
use App\Enums\ProjectStatus;
use App\Models\Project;
use App\Models\Team;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;

final class ProjectService
{
    public function __construct(
        private readonly ProjectRepositoryInterface $projects,
    ) {}

    public function listForTeam(Team $team, int $perPage = 15): LengthAwarePaginator
    {
        return $this->projects->findByTeam($team->id, $perPage);
    }

    public function create(CreateProjectDTO $dto, Team $team): Project
    {
        $this->ensureTeamCanCreateProject($team);

        // Regla de negocio: slur unico dentro del team
        // No se pasa el team para evitar inyecciones de dependencias en el repositorio, se pasa el teamId de dto
        $slug = $this->resolveUniqueSlug($dto->slug, $dto->teamId);

        // Si el slug cambió, necesitamos un DTO actualizado
        // Como los DTOs son readonly, creamos uno nuevo
        if ($slug !== $dto->slug) {
            $dto = new CreateProjectDTO(
                name:        $dto->name,
                teamId:      $dto->teamId,
                ownerId:     $dto->ownerId,
                slug:        $slug,
                description: $dto->description,
                status:      $dto->status,
                color:       $dto->color,
                dueDate:     $dto->dueDate,
            );
        }

        $project = DB::transaction(function() use ($dto) {
            return $this->projects->create($dto);
        });

        // Disparar evento FUERA de la transacción
        // (para que los listeners que envían emails/notificaciones
        //  no se disparen si la transacción falla)
        Event::dispatch(new ProjectCreated($project));

        return $project;
    }

    public function update(Project $project, UpdateProjectDTO $dto): Project
    {
        // Regla de negocio: no se puede editar un proyecto archivado
        if(!ProjectStatus::from($project->status)->isEditable()) {
            throw new ProjectNotEditableException(
                "El proyecto '{$project->name}' está archivado y no puede editarse."
            );
        }

        // Solo pasamos los datos que pueden cambiar, no el teamId ni el ownerId
        return DB::transaction(function() use ($project, $dto) {
            return $this->projects->update($project, $dto);
        });
    }

    public function archive(Project $project): Project
    {
        if($project->status === ProjectStatus::Archived->value) {
            return $project; // ya está archivado, no hacemos nada
        }

        $dto = new UpdateProjectDTO(
            name:        $project->name,
            description: $project->description,
            status:      ProjectStatus::Archived,
            color:       $project->color,
            dueDate:     $project->due_date ? \Carbon\Carbon::parse($project->due_date) : null,
        );

        $project = DB::transaction(function() use ($project, $dto) {
            return $this->projects->update($project, $dto);
        });

        Event::dispatch(new ProjectArchived($project));

        return $project;
    }

    public function delete(Project $project): void
    {
        if ($project->status !== ProjectStatus::Archived->value) {
            throw new ProjectNotEditableException(
                'Solo los proyectos archivados pueden eliminarse.'
            );
        }

        DB::transaction(function() use ($project) {
            return $this->projects->delete($project);
        });
    }

    // ─── Métodos privados (reglas internas) ──────────────────────────

    private function ensureTeamCanCreateProject(Team $team): void
    {
        $limit   = config("saas.plans.{$team->plan}.projects_limit");
        $current = $this->projects->countByTeam($team->id);

        if ($current >= $limit) {
            throw new PlanLimitReachedException(
                "Tu plan {$team->plan} permite un máximo de {$limit} proyectos. " .
                'Actualiza tu plan para crear más.'
            );
        }
    }

    private function resolveUniqueSlug(string $baseSlug, int $teamId): string
    {
        $slug    = $baseSlug;
        $counter = 1;

        while ($this->projects->existsBySlugInTeam($slug, $teamId)) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }

}
