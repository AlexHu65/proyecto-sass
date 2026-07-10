<?php

declare(strict_types=1);

namespace App\Domain\Projects\Events;

final class ProjectCreated
{
    public function __construct(
        public readonly int $projectId,
        public readonly int $teamId,
        public readonly int $ownerId,
    ) {}
}
