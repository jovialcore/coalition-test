<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_a_project_and_selects_it(): void
    {
        $response = $this->post(route('projects.store'), ['name' => 'Website']);

        $project = Project::firstWhere('name', 'Website');

        $response->assertRedirect(route('tasks.index', ['project' => $project]));
    }

    public function test_project_names_must_be_unique(): void
    {
        Project::factory()->create(['name' => 'Website']);

        $this->post(route('projects.store'), ['name' => 'Website'])
            ->assertSessionHasErrorsIn('project', 'name');
    }
}
