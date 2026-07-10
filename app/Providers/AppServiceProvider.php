<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureModels();
        $this->configureApiResponses();
        $this->configureQueryLogging();
    }

    private function configureModels(): void
    {
        // Previene lazy loading en desarrollo (detecta N+1 al instante)
        Model::preventLazyLoading(! app()->isProduction());

        // Previene silent discarding de atributos no en $fillable
        Model::preventSilentlyDiscardingAttributes(! app()->isProduction());

        // Previene acceder a atributos que no existen en el modelo
        Model::preventAccessingMissingAttributes(! app()->isProduction());
    }

    private function configureApiResponses(): void
    {
        // Elimina el wrapper "data" de los API Resources cuando se quiere
        // (lo dejaremos activado, pero vale la pena saber que existe)
        // JsonResource::withoutWrapping();
    }

    private function configureQueryLogging(): void
    {
        if (app()->isLocal() && config('app.debug')) {
            DB::listen(function ($query) {
                if ($query->time > 1000) { // queries lentas: > 1 segundo
                    Log::warning('Slow query detected', [
                        'sql' => $query->sql,
                        'bindings' => $query->bindings,
                        'time_ms' => $query->time,
                    ]);
                }
            });
        }
    }
}
