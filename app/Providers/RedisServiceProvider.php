<?php

declare(strict_types=1);

namespace App\Providers;

use App\Infraestructure\Cache\RedisCacheService;
use Illuminate\Support\Facades\Redis;
use Illuminate\Support\ServiceProvider;

final class RedisServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Registramos RedisCacheService como singleton porque:
        // 1. No tiene estado mutable
        // 2. Es costoso de construir (mantiene conexión a Redis)
        // 3. Queremos la misma conexión en toda la request

        $this->app->singleton(
            abstract: RedisCacheService::class,
            concrete: function ($app): RedisCacheService {
                return new RedisCacheService(
                    // 'cache' es la conexión de Redis definida en
                    // config/database.php → redis → cache
                    // Usa el REDIS_CACHE_DB del .env
                    redis:      Redis::connection('cache'),
                    prefix:     config('cache.prefix'),
                    defaultTtl: config('saas.cache.projects_ttl'),
                );
            },
        );

    }

    public function boot(): void
    {
        // boot() se llama DESPUÉS de que todos los providers
        // han sido registrados. Aquí puedes usar servicios
        // de otros providers con seguridad.

        // Configuramos el comportamiento de Redis en runtime
        Redis::connection('cache')->client()->setOption(
            \Redis::OPT_SERIALIZER,
            \Redis::SERIALIZER_IGBINARY, // serialización más rápida que PHP nativo
        );
    }
}
