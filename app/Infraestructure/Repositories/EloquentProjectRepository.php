<?php

declare(strict_types=1);

namespace App\Infraestructure\Repositories;

use App\Contracts\Repositories\ProjectRepositoryInterface;
use App\Domain\Projects\DTOs\CreateProjectDTO;
use App\Domain\Projects\DTOs\UpdateProjectDTO;
use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

final class EloquentProjectRepository implements ProjectRepositoryInterface
{
    public function findById(int $id): ?Project
    {
        return Project::query()->find($id);
    }

    public function findByIdOrFail(int $id): Project
    {
        return Project::query()->findOrFail($id);
    }

    public function findByTeam(int $teamId, int $perPage = 15): LengthAwarePaginator
    {
        return Project::query()
            ->where('team_id', $teamId)
            ->with('owner:id,name,email', 'latestActivity')
            ->withCount('tasks')
            ->orderBy('updated_at')
            ->paginate($perPage);
    }

    public function findActiveByTeam(int $teamId): Collection
    {
        return Project::query()
            ->where('team_id', $teamId)
            ->where('status', 'active')
            ->select(['id', 'name', 'slug', 'color'])
            ->orderBy('name')
            ->get();
    }

    public function create(CreateProjectDTO $dto): Project
    {
        return Project::query()->create([
            'name' => $dto->name,
            'team_id' => $dto->teamId,
            'owner_id' => $dto->ownerId,
            'slug' => $dto->slug,
            'description' => $dto->description,
            'status' => $dto->status->value,
            'color' => $dto->color,
            'due_date' => $dto->dueDate?->format('Y-m-d')
        ]);
    }

    public function update(Project $project, UpdateProjectDTO $dto): Project
    {
        $project->update([
            'name' => $dto->name,
            'description' => $dto->description,
            'status' => $dto->status->value,
            'color' => $dto->color,
            'due_date' => $dto->dueDate?->format('Y-m-d')
        ]);

        return $project;
    }

    public function delete(Project $project): bool
    {
        return (bool) $project->delete();
    }

    public function countByTeam(int $teamId): int
    {
        return Project::query()
            ->where('team_id', $teamId)
            ->count();
    }

    public function existsBySlugInTeam(string $slug, int $teamId): bool
    {
        return Project::query()
            ->where('team_id', $teamId)
            ->where('slug', $slug)
            ->exists();
    }

}
