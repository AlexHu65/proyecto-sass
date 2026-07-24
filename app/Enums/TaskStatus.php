<?php

declare(strict_types=1);

namespace App\Enums;

enum TaskStatus: string
{
    case Pending   = 'pending';
    case InProgress = 'in_progress';
    case Completed  = 'completed';
    case OnHold     = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::Pending   => 'Pending',
            self::InProgress => 'In Progress',
            self::Completed  => 'Completed',
            self::OnHold     => 'On Hold',
        };
    }

    public function isEditable(): bool
    {
        return $this !== self::Completed;
    }
}
