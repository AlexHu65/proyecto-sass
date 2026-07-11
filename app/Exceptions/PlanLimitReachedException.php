<?php

declare(strict_types=1);

namespace App\Exceptions;

use RuntimeException;

final class PlanLimitReachedException extends RuntimeException
{
    public function __construct(string $message = 'Has alcanzado el límite de tu plan.')
    {
        parent::__construct($message);
    }
}
