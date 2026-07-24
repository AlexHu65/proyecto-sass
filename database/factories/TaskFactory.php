<?php
// database/factories/TaskFactory.php
declare(strict_types=1);

namespace Database\Factories;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

final class TaskFactory extends Factory
{
    public function definition(): array
    {
        return [
            'project_id'  => ProjectFactory::new(),
            'assignee_id' => null,
            'title'       => $this->faker->sentence(4),
            'description' => $this->faker->optional()->paragraph(),
            'status'      => TaskStatus::Pending,
            'priority'    => $this->faker->randomElement(TaskPriority::cases()),
            'position'    => $this->faker->numberBetween(1, 100),
            'due_date'    => null,
            'completed_at'=> null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn() => [
            'status'       => TaskStatus::Completed,
            'completed_at' => now(),
        ]);
    }

    public function highPriority(): static
    {
        return $this->state(fn() => [
            'priority' => TaskPriority::High,
        ]);
    }

    public function assigned(int $userId): static
    {
        return $this->state(fn() => [
            'assignee_id' => $userId,
        ]);
    }
}
