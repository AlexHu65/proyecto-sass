<?php

declare(strict_types=1);

namespace App\Domain\Projects\DTOs;

use App\Enums\ProjectStatus;
use Illuminate\Http\Request;

final class UpdateProjectDTO
{
    public function __construct(
        public readonly string        $name,
        public readonly ?string       $description,
        public readonly ProjectStatus $status,
        public readonly ?string       $color,
        public readonly ?\DateTimeImmutable $dueDate,
    ) {}


    public static function fromRequest(Request $request): self
    {
        return new self(
            name:        $request->string('name')->trim()->value(),
            description: $request->filled('description')
                             ? $request->string('description')->trim()->value()
                             : null,
            status:      ProjectStatus::from($request->string('status')->value()),
            color:       $request->filled('color') ? $request->string('color')->value() : null,
            dueDate:     $request->filled('due_date')
                             ? new \DateTimeImmutable($request->string('due_date')->value())
                             : null,
        );
    }
}
