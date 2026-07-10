<?php

declare(strict_types=1);

namespace App\Contracts\Repositories;

use App\Models\Project;
use App\Domain\Projects\DTOs\CreateProjectDTO;
use App\Domain\Projects\DTOs\UpdateProjectDTO;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

interface ProjectRepositoryInterface
{
    public function findById(int $id): ?Project;

    public function findByIdOrFail(int $id): Project;

    public function findByTeam(int $teamId, int $perPage = 15): LengthAwarePaginator;

    public function findActiveByTeam(int $teamId): Collection;

    public function create(CreateProjectDTO $dto): Project;

    public function update(Project $project, UpdateProjectDTO $dto): Project;

    public function delete(Project $project): bool;

    public function countByTeam(int $teamId): int;

    public function existsBySlugInTeam(string $slug, int $teamId): bool;
}
