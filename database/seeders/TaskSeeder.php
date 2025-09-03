<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    public function run(): void
    {
        $john = User::where('email', 'john@example.com')->first();
        $jane = User::where('email', 'jane@example.com')->first();

        $tasks = [
            [
                'title' => 'Setup project',
                'description' => 'Initialize the project structure',
                'column' => 'Done',
                'user_id' => $john->id,
            ],
            [
                'title' => 'Design database',
                'description' => 'Create database schema',
                'column' => 'Done',
                'user_id' => $john->id,
            ],
            [
                'title' => 'Implement API',
                'description' => 'Build REST API endpoints',
                'column' => 'In Progress',
                'user_id' => $john->id,
            ],
            [
                'title' => 'Write tests',
                'description' => 'Create unit and integration tests',
                'column' => 'Review',
                'user_id' => $john->id,
            ],
            [
                'title' => 'Deploy application',
                'description' => 'Deploy to production',
                'column' => 'Backlog',
                'user_id' => $john->id,
            ],
            [
                'title' => 'User authentication',
                'description' => 'Implement login system',
                'column' => 'Done',
                'user_id' => $jane->id,
            ],
            [
                'title' => 'Frontend development',
                'description' => 'Build React components',
                'column' => 'In Progress',
                'user_id' => $jane->id,
            ],
            [
                'title' => 'Code review',
                'description' => 'Review pull requests',
                'column' => 'Review',
                'user_id' => $jane->id,
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}

