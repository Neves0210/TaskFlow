<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin TaskFlow',
            'email' => 'admin@taskflow.test',
            'password' => Hash::make('password'),
        ]);

        $collaborators = User::factory()
            ->count(8)
            ->collaborator()
            ->create();

        Project::factory()
            ->count(6)
            ->create()
            ->each(function (Project $project) use ($admin, $collaborators): void {
                Task::factory()
                    ->count(fake()->numberBetween(4, 9))
                    ->for($project)
                    ->state(fn (): array => [
                        'assigned_user_id' => $collaborators->random()->id,
                    ])
                    ->create()
                    ->each(function (Task $task) use ($admin, $collaborators): void {
                        Comment::factory()
                            ->count(fake()->numberBetween(1, 4))
                            ->for($task)
                            ->state(fn (): array => [
                                'user_id' => fake()->randomElement([$admin->id, $collaborators->random()->id]),
                            ])
                            ->create();
                    });
            });

        User::factory()->create([
            'name' => 'Colaborador Demo',
            'email' => 'colaborador@taskflow.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Collaborator->value,
        ]);
    }
}
