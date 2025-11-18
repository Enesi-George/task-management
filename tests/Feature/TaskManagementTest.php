<?php

use App\Models\Project;
use App\Models\Task;


test('shows only tasks for the selected project', function () {
    $projectA = Project::create(['name' => 'Project A']);
    $projectB = Project::create(['name' => 'Project B']);

    $taskA1 = Task::create([
        'name' => 'Task A1',
        'priority' => 1,
        'project_id' => $projectA->id,
    ]);

    $taskB1 = Task::create([
        'name' => 'Task B1',
        'priority' => 1,
        'project_id' => $projectB->id,
    ]);

    $response = $this->get(route('tasks.index', ['project_id' => $projectA->id]));

    $response
        ->assertOk()
        ->assertSeeText('Project A')
        ->assertSeeText('Task A1')
        ->assertDontSeeText('Task B1');
});

test('creates a task at the end of the project task list with the next priority', function () {
    $project = Project::create(['name' => 'Project']);

    Task::create([
        'name' => 'Existing Task 1',
        'priority' => 1,
        'project_id' => $project->id,
    ]);

    Task::create([
        'name' => 'Existing Task 2',
        'priority' => 2,
        'project_id' => $project->id,
    ]);

    $response = $this->post(route('tasks.store'), [
        'name' => 'New Task',
        'project_id' => $project->id,
    ]);

    $response->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

    $this->assertDatabaseHas('tasks', [
        'name' => 'New Task',
        'project_id' => $project->id,
        'priority' => 3,
    ]);
});

test('deletes a task and renormalizes priorities for remaining tasks', function () {
    $project = Project::create(['name' => 'Project']);

    $task1 = Task::create([
        'name' => 'Task 1',
        'priority' => 1,
        'project_id' => $project->id,
    ]);

    $task2 = Task::create([
        'name' => 'Task 2',
        'priority' => 2,
        'project_id' => $project->id,
    ]);

    $task3 = Task::create([
        'name' => 'Task 3',
        'priority' => 3,
        'project_id' => $project->id,
    ]);

    // Delete the middle task.
    $response = $this->delete(route('tasks.destroy', $task2));

    $response->assertRedirect(route('tasks.index', ['project_id' => $project->id]));

    $this->assertDatabaseMissing('tasks', [
        'id' => $task2->id,
    ]);

    // remaining tasks should be in order of prority 1 and 2.
    $this->assertDatabaseHas('tasks', [
        'id' => $task1->id,
        'priority' => 1,
    ]);

    $this->assertDatabaseHas('tasks', [
        'id' => $task3->id,
        'priority' => 2,
    ]);
});

test('reorders tasks using the reorder endpoint and updates priorities', function () {
    $project = Project::create(['name' => 'Project']);

    $task1 = Task::create([
        'name' => 'Task 1',
        'priority' => 1,
        'project_id' => $project->id,
    ]);

    $task2 = Task::create([
        'name' => 'Task 2',
        'priority' => 2,
        'project_id' => $project->id,
    ]);

    $task3 = Task::create([
        'name' => 'Task 3',
        'priority' => 3,
        'project_id' => $project->id,
    ]);

    // new order in task3, task1, task2.
    $response = $this->post(route('tasks.reorder'), [
        'task_ids' => [
            $task3->id,
            $task1->id,
            $task2->id,
        ],
    ]);

    $response->assertNoContent();

    $this->assertDatabaseHas('tasks', [
        'id' => $task3->id,
        'priority' => 1,
    ]);

    $this->assertDatabaseHas('tasks', [
        'id' => $task1->id,
        'priority' => 2,
    ]);

    $this->assertDatabaseHas('tasks', [
        'id' => $task2->id,
        'priority' => 3,
    ]);
});
