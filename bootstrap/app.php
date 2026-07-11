<?php

declare(strict_types=1);

use App\Http\Middleware\EnsureTeamAccess;
use App\Http\Middleware\TrackLastActivity;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Exceptions\PlanLimitReachedException;
use App\Exceptions\ProjectNotEditableException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
        apiPrefix: 'api/v1',   // prefijo global para la API
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->api(prepend: [
            TrackLastActivity::class,
        ]);

        // Alias de middleware
        $middleware->alias([
            'team.access' => EnsureTeamAccess::class,
        ]);

        // Excluir rutas de CSRF (para API)
        $middleware->validateCsrfTokens(except: [
            'api/*',
            'stripe/webhook',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (PlanLimitReachedException $e) {
        return response()->json([
            'message' => $e->getMessage(),
            'type'    => 'plan_limit',
            ], 402); // Payment Required
        });

        $exceptions->render(function (ProjectNotEditableException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'type'    => 'not_editable',
            ], 422);
        });

    })->create();
