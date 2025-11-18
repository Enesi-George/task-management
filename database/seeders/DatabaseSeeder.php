<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $project = Project::firstOrCreate(
            ['name' => 'My Project'],
            []
        );

        if ($project->tasks()->count() === 0) {
            $tasks = [
                'Set up Docker and run the app',
                'Create tasks and projects',
                'Reorder tasks with drag and drop',
            ];

            foreach ($tasks as $index => $name) {
                Task::create([
                    'name' => $name,
                    'project_id' => $project->id,
                    'priority' => $index + 1,
                ]);
            }
        }
    }
}
