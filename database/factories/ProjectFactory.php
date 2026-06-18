<?php

namespace Database\Factories;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Project>
 */
class ProjectFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->catchPhrase(),
            'description' => fake()->paragraph(),
            'start_date' => fake()->dateTimeBetween('-2 months', '+1 week'),
            'end_date' => fake()->optional()->dateTimeBetween('+2 weeks', '+4 months'),
            'status' => fake()->randomElement(ProjectStatus::cases())->value,
        ];
    }
}
