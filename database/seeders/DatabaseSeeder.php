<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $project = Project::create(['name' => 'Website Launch']);

        collect([
            'Design the homepage',
            'Write the about page copy',
            'Set up the contact form',
            'Test on mobile devices',
            'Go live',
        ])->each(fn (string $name) => $project->tasks()->create(['name' => $name]));

        Project::create(['name' => 'this is a new project'])
            ->tasks()
            ->create(['name' => 'The task for it']);
    }
}
