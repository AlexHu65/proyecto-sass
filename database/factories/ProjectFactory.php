<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Team;
use App\Models\User;
use App\Models\Task;
use App\Models\Project;
use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

final class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->unique()->words(3, true);

        return [
            'team_id'     => Team::factory(),
            'owner_id'    => User::factory(),
            'name'        => ucwords($name),
            'slug'        => str($name)->slug()->value(),
            'description' => $this->faker->optional()->sentence(),
            'status'      => ProjectStatus::Active,
            'color'       => $this->faker->hexColor(),
            'due_date'    => null,
        ];
    }

    // Estado: proyecto archivado
    public function archived(): static
    {
        return $this->state(fn() => [
            'status' => ProjectStatus::Archived,
        ]);
    }

    // Estado: proyecto con fecha vencida
    public function overdue(): static
    {
        return $this->state(fn() => [
            'due_date' => now()->subDays(rand(1, 30))->format('Y-m-d'),
            'status'   => ProjectStatus::Active,
        ]);
    }

    // Estado: proyecto completo con relaciones
    public function withTasks(int $count = 5): static
    {
        return $this->has(
            Task::factory()->count($count),
            'tasks'
        );
    }

    // afterCreating: lógica post-creación que necesita el ID
    public function configure(): static
    {
        return $this->afterCreating(function (Project $project) {
            Activity::factory()->create([
                'team_id'      => $project->team_id,
                'subject_type' => Project::class,
                'subject_id'   => $project->id,
                'event'        => 'created',
            ]);
        });
    }
}
