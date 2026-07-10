<?php

// app/Enums/ProjectStatus.php
declare(strict_types=1);

namespace App\Enums;

enum ProjectStatus: string
{
    case Active   = 'active';
    case Archived = 'archived';
    case OnHold   = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::Active   => 'Active',
            self::Archived => 'Archived',
            self::OnHold   => 'On Hold',
        };
    }

    public function isEditable(): bool
    {
        return $this !== self::Archived;
    }
}
