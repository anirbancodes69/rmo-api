<?php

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
        // Create some users
        $users = \App\Models\User::factory(5)->create();

        // Create one workspace with projects and tasks
        $workspace = \App\Models\Workspace::factory()
            ->has(
                \App\Models\Project::factory()
                    ->count(3)
                    ->has(
                        \App\Models\Task::factory()
                            ->count(10)
                            ->state(function (array $attributes) use ($users) {
                                return [
                                    'creator_id' => $users->random()->id,
                                    'assignee_id' => $users->random()->id,
                                ];
                            })
                    )
            )
            ->create();

        // Add all users to the workspace with random roles
        foreach ($users as $user) {
            $role = fake()->randomElement(['admin', 'member']);
            $workspace->users()->attach($user->id, ['role' => $role]);
        }

        // Create a demo user for testing
        $demoUser = \App\Models\User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.com',
        ]);

        // Create a demo workspace
        $demoWorkspace = \App\Models\Workspace::factory()->create([
            'name' => 'Demo Company',
            'slug' => 'demo-company',
        ]);

        // Add demo user as admin
        $demoWorkspace->users()->attach($demoUser->id, ['role' => 'admin']);

        // Create demo projects and tasks
        $demoProjects = \App\Models\Project::factory()
            ->count(2)
            ->for($demoWorkspace)
            ->has(
                \App\Models\Task::factory()
                    ->count(5)
                    ->state(function (array $attributes) use ($demoUser) {
                        return [
                            'creator_id' => $demoUser->id,
                            'assignee_id' => $demoUser->id,
                        ];
                    })
            )
            ->create();
    }
}
