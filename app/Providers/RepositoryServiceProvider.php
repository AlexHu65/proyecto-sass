<?php

declare(strict_types=1);

namespace App\Providers;

use App\Services\ProjectService;
use App\Contracts\Repositories\ProjectRepositoryInterface;
// use App\Contracts\Repositories\TaskRepositoryInterface;
use App\Infraestructure\Repositories\EloquentProjectRepository;
// use App\Infraestructure\Repositories\EloquentTaskRepository;
use Illuminate\Support\ServiceProvider;
use App\Infraestructure\Repositories\CachedProjectRepository;

final class RepositoryServiceProvider extends ServiceProvider
{
    public array $bindings = [
        ProjectRepositoryInterface::class => EloquentProjectRepository::class,
        // TaskRepositoryInterface::class    => EloquentTaskRepository::class,
    ];

    public function register(): void
    {
        // EloquentProjectRepository no necesita binding — Laravel
        // lo resuelve automáticamente porque es una clase concreta.

        // Registramos el CachedRepository como singleton porque
        // mantiene la misma instancia del inner repository.
        $this->app->singleton(CachedProjectRepository::class);

         // ──────────────────────────────────────────────────────────────
        // CONTEXTUAL BINDING
        // "Cuando ProjectService pida ProjectRepositoryInterface,
        //  dale CachedProjectRepository"
        //
        // "Cuando CUALQUIER OTRA COSA pida ProjectRepositoryInterface,
        //  dale EloquentProjectRepository"
        // ──────────────────────────────────────────────────────────────

        $this->app
            ->when(ProjectService::class)
            ->needs(ProjectRepositoryInterface::class)
            ->give(CachedProjectRepository::class);

        // Binding por defecto para todo lo demás (tests, comandos, etc.)
        $this->app->bind(
            ProjectRepositoryInterface::class,
            EloquentProjectRepository::class,
        );

    }
}
