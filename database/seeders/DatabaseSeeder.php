<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Datos base que existen en TODOS los ambientes
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Datos de desarrollo — nunca en producción
        if (app()->isLocal() || app()->environment('staging')) {
            $this->call([
                DevelopmentSeeder::class,
            ]);
        }
    }
}
