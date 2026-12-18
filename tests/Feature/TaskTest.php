<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_only_the_selected_projects_tasks_in_priority_order(): void
    {
        $project = Project::factory()->create();
        $first = Task::factory()->for($project)->create(['name' => 'First task']);
        $second = Task::factory()->for($project)->create(['name' => 'Second task']);
        $other = Task::factory()->create(['name' => 'Other project task']);

        $this->get(route('tasks.index', ['project' => $project]))
            ->assertOk()
            ->assertSeeInOrder([$first->name, $second->name])
            ->assertDontSee($other->name);
    }

    public function test_it_creates_a_task_at_the_bottom_of_the_list(): void
    {
        $project = Project::factory()->create();
        Task::factory()->for($project)->count(2)->create();

        $this->post(route('tasks.store'), ['project_id' => $project->id, 'name' => 'Write report'])
            ->assertRedirect(route('tasks.index', ['project' => $project->id]));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'name' => 'Write report',
            'priority' => 3,
        ]);
    }

    public function test_it_requires_a_name_to_create_a_task(): void
    {
        $project = Project::factory()->create();

        $this->post(route('tasks.store'), ['project_id' => $project->id, 'name' => ''])
            ->assertSessionHasErrors('name');
    }

    public function test_it_updates_a_task(): void
    {
        $task = Task::factory()->create();

        $this->put(route('tasks.update', $task), ['name' => 'Renamed'])
            ->assertRedirect(route('tasks.index', ['project' => $task->project_id]));

        $this->assertSame('Renamed', $task->fresh()->name);
    }

    public function test_it_deletes_a_task_and_closes_the_priority_gap(): void
    {
        $project = Project::factory()->create();
        [$first, $second, $third] = Task::factory()->for($project)->count(3)->create();

        $this->delete(route('tasks.destroy', $second))
            ->assertRedirect(route('tasks.index', ['project' => $project->id]));

        $this->assertModelMissing($second);
        $this->assertSame(1, $first->fresh()->priority);
        $this->assertSame(2, $third->fresh()->priority);
    }

    public function test_it_reorders_tasks(): void
    {
        $project = Project::factory()->create();
        [$first, $second, $third] = Task::factory()->for($project)->count(3)->create();

        $this->patchJson(route('api.tasks.reorder'), [
            'project_id' => $project->id,
            'tasks' => [$third->id, $first->id, $second->id],
        ])->assertNoContent();

        $this->assertSame(1, $third->fresh()->priority);
        $this->assertSame(2, $first->fresh()->priority);
        $this->assertSame(3, $second->fresh()->priority);
    }

    public function test_it_rejects_reordering_tasks_from_another_project(): void
    {
        $project = Project::factory()->create();
        $task = Task::factory()->create();

        $this->patchJson(route('api.tasks.reorder'), [
            'project_id' => $project->id,
            'tasks' => [$task->id],
        ])->assertJsonValidationErrors('tasks.0');
    }
}
