<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use Illuminate\Database\Seeder;

final class DevelopmentSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario de prueba predecible para desarrollo
        $user = User::factory()->create([
            'name'  => 'Dev User',
            'email' => 'dev@saas-tareas.test',
        ]);

        $team = Team::factory()->create([
            'owner_id' => $user->id,
            'name'     => 'Dev Team',
            'plan'     => 'pro',
        ]);

        // 3 proyectos activos con tareas mixtas
        Project::factory()
            ->count(3)
            ->for($team)
            ->has(Task::factory()->count(10), 'tasks')
            ->create(['owner_id' => $user->id]);

        // 1 proyecto vencido
        Project::factory()
            ->overdue()
            ->for($team)
            ->has(Task::factory()->count(5)->highPriority(), 'tasks')
            ->create(['owner_id' => $user->id]);

        // 1 proyecto archivado
        Project::factory()
            ->archived()
            ->for($team)
            ->create(['owner_id' => $user->id]);

        $this->command->info('✅ Development seed completado.');
        $this->command->info("   Email: dev@saas-tareas.test");
        $this->command->info("   Password: password");
    }
}
