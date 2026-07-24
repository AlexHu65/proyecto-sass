<?php

declare(strict_types=1);

namespace App\Infraestructure\Repositories;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Infraestructure\Repositories\EloquentProjectRepository;
use App\Domain\Projects\DTOs\CreateProjectDTO;
use App\Domain\Projects\DTOs\UpdateProjectDTO;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

final class CachedProjectRepository implements ProjectRepositoryInterface
{
    // El TTL viene de config para poder ajustarlo por ambiente
    private int $ttl;

    public function __construct(
        // Inyectamos el repository real — este hace el trabajo pesado
        // Este es el patrón Decorator: envolvemos sin modificar el original
        private readonly EloquentProjectRepository $inner,
    ) {
        $this->ttl = config('saas.cache.projects_ttl', 3600);
    }

    public function findById(int $id): ?Project
    {
        // cache()->remember devuelve el valor del cache si existe,
        // o ejecuta el closure y guarda el resultado si no existe.
        // Esto es el patrón cache-aside: la app maneja el cache.

        return Cache::tags(['projects'])->remember(
            key:     "project:{$id}",
            ttl:     $this->ttl,
            callback: fn() => $this->inner->findById($id),
        );
    }

    public function findByIdOrFail(int $id): Project
    {
        return Cache::tags(['projects'])->remember(
            key:     "project:{$id}",
            ttl:     $this->ttl,
            callback: fn() => $this->inner->findByIdOrFail($id),
        );
    }

    public function findByTeam(int $teamId, int $perPage = 15): LengthAwarePaginator
    {
        // Para paginación incluimos la página actual en la clave
        // para que cada página tenga su propio cache
        $page = request()->integer('page', 1);

        return Cache::tags(['projects', "team:{$teamId}"])->remember(
            key:      "team:{$teamId}:projects:page:{$page}:per:{$perPage}",
            ttl:      $this->ttl,
            callback: fn() => $this->inner->findByTeam($teamId, $perPage),
        );
    }

    public function findActiveByTeam(int $teamId): Collection
    {
        return Cache::tags(['projects', "team:{$teamId}"])->remember(
            key:      "team:{$teamId}:projects:active",
            ttl:      $this->ttl,
            callback: fn() => $this->inner->findActiveByTeam($teamId),
        );
    }

    public function create(CreateProjectDTO $dto): Project
    {
        $project = $this->inner->create($dto);

        // Al crear un proyecto, invalidamos TODOS los caches del team
        // porque las listas del team ya no son válidas.
        // Con tags esto es una sola línea en vez de borrar clave por clave.
        Cache::tags(["team:{$dto->teamId}"])->flush();

        return $project;
    }

    public function update(Project $project, UpdateProjectDTO $dto): Project
    {
        $updated = $this->inner->update($project, $dto);

        // Invalidamos el proyecto específico y las listas del team
        Cache::tags(['projects', "team:{$project->team_id}"])->flush();

        return $updated;
    }

    public function delete(Project $project): bool
    {
        $result = $this->inner->delete($project);

        Cache::tags(['projects', "team:{$project->team_id}"])->flush();

        return $result;
    }

    public function countByTeam(int $teamId): int
    {
        // El conteo también se cachea — se usa en cada create() para
        // verificar el límite del plan. Sin cache, es un COUNT() extra
        // en cada request que crea un proyecto.
        return Cache::tags(["team:{$teamId}"])->remember(
            key:      "team:{$teamId}:projects:count",
            ttl:      $this->ttl / 2, // conteo se invalida más rápido
            callback: fn() => $this->inner->countByTeam($teamId),
        );
    }

    public function existsBySlugInTeam(string $slug, int $teamId): bool
    {
        // Esto NO se cachea — es una verificación de unicidad que
        // debe ser siempre fresca para evitar slugs duplicados.
        return $this->inner->existsBySlugInTeam($slug, $teamId);
    }
}
