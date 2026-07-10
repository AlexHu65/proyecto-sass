<?php

declare(strict_types=1);

namespace App\Domain\Projects\DTOs;

use App\Enums\ProjectStatus;
use Illuminate\Http\Request;

final class CreateProjectDTO
{
    public function __construct(
        public readonly string        $name,
        public readonly int           $teamId,
        public readonly int           $ownerId,
        public readonly string        $slug,
        public readonly ?string       $description,
        public readonly ProjectStatus $status,
        public readonly ?string       $color,
        public readonly ?\DateTimeImmutable $dueDate,
    ) {}


    public static function fromRequest(Request $request, int $teamId, int $ownerId): self
    {
        return new self(
            name:        $request->string('name')->trim()->value(),
            teamId:      $teamId,
            ownerId:     $ownerId,
            slug:        str($request->string('name')->value())->slug()->value(),
            description: $request->filled('description')
                             ? $request->string('description')->trim()->value()
                             : null,
            status:      ProjectStatus::from($request->string('status', 'active')->value()),
            color:       $request->filled('color') ? $request->string('color')->value() : null,
            dueDate:     $request->filled('due_date')
                             ? new \DateTimeImmutable($request->string('due_date')->value())
                             : null,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name:        $data['name'],
            teamId:      $data['team_id'],
            ownerId:     $data['owner_id'],
            slug:        $data['slug'] ?? str($data['name'])->slug()->value(),
            description: $data['description'] ?? null,
            status:      isset($data['status'])
                             ? ProjectStatus::from($data['status'])
                             : ProjectStatus::Active,
            color:       $data['color'] ?? null,
            dueDate:     isset($data['due_date'])
                             ? new \DateTimeImmutable($data['due_date'])
                             : null,
        );
    }
}
