<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $projects = Project::orderBy('name')->get();

        $selectedProjectId = $request->query('project_id');
        if ($selectedProjectId === null && $projects->isNotEmpty()) {
            $selectedProjectId = $projects->first()->id;
        }

        $selectedProject = $projects->firstWhere('id', $selectedProjectId);

        $tasks = collect();
        if ($selectedProject) {
            $tasks = $selectedProject->tasks()->orderBy('priority')->get();
        }

        return view('tasks.index', [
            'projects' => $projects,
            'selectedProject' => $selectedProject,
            'tasks' => $tasks,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request): View
    {
        $projects = Project::orderBy('name')->get();
        $selectedProjectId = $request->query('project_id');

        return view('tasks.create', [
            'projects' => $projects,
            'selectedProjectId' => $selectedProjectId,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_id' => ['required', 'exists:projects,id'],
        ]);

        $projectId = (int) $validated['project_id'];

        $nextPriority = (int) Task::where('project_id', $projectId)->max('priority');
        $nextPriority = $nextPriority > 0 ? $nextPriority + 1 : 1;

        Task::create([
            'name' => $validated['name'],
            'project_id' => $projectId,
            'priority' => $nextPriority,
        ]);

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('status', 'Task created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task): View
    {
        $projects = Project::orderBy('name')->get();

        return view('tasks.edit', [
            'task' => $task,
            'projects' => $projects,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'project_id' => ['required', 'exists:projects,id'],
        ]);

        $originalProjectId = $task->project_id;
        $newProjectId = (int) $validated['project_id'];

        $task->name = $validated['name'];

        if ($originalProjectId !== $newProjectId) {
            // move task to a different project and assign it to the end of the new project's list.
            $task->project_id = $newProjectId;
            $nextPriority = (int) Task::where('project_id', $newProjectId)->max('priority');
            $task->priority = $nextPriority > 0 ? $nextPriority + 1 : 1;
        }

        $task->save();

        return redirect()
            ->route('tasks.index', ['project_id' => $newProjectId])
            ->with('status', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;
        $task->delete();

        // normalize priorities for the remaining tasks in the project.
        $this->normalizePrioritiesForProject($projectId);

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('status', 'Task deleted successfully.');
    }

    public function reorder(Request $request): Response
    {
        $validated = $request->validate([
            'task_ids' => ['required', 'array'],
            'task_ids.*' => ['integer', 'exists:tasks,id'],
        ]);

        $taskIds = $validated['task_ids'];

        // update priorities according to the new order.
        foreach ($taskIds as $index => $taskId) {
            Task::whereKey($taskId)->update(['priority' => $index + 1]);
        }

        return response()->noContent();
    }

    private function normalizePrioritiesForProject(int $projectId): void
    {
        $tasks = Task::where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('updated_at')
            ->get();

        foreach ($tasks as $index => $task) {
            $task->update(['priority' => $index + 1]);
        }
    }
}
