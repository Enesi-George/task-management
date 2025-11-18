<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tasks') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Flash status message --}}
            @if (session('status'))
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
                    {{ session('status') }}
                </div>
            @endif

            {{-- Project selection & creation --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                    <div class="w-full sm:w-auto">
                        <h3 class="font-semibold mb-2">Select project</h3>
                        <form method="GET" action="{{ route('tasks.index') }}" class="flex items-center gap-2">
                            <select
                                name="project_id"
                                class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                @if($projects->isEmpty()) disabled @endif
                                onchange="this.form.submit()"
                            >
                                @forelse($projects as $project)
                                    <option value="{{ $project->id }}" @selected(optional($selectedProject)->id === $project->id)>
                                        {{ $project->name }}
                                    </option>
                                @empty
                                    <option value="">No projects yet</option>
                                @endforelse
                            </select>
                            <noscript>
                                <button
                                    type="submit"
                                    class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm rounded-md bg-gray-50 hover:bg-gray-100"
                                >
                                    Go
                                </button>
                            </noscript>
                        </form>
                    </div>

                    <div class="w-full sm:w-auto">
                        <h3 class="font-semibold mb-2">Create new project</h3>
                        <form method="POST" action="{{ route('projects.store') }}" class="flex flex-col sm:flex-row gap-2">
                            @csrf
                            <input
                                type="text"
                                name="name"
                                required
                                maxlength="255"
                                class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 flex-1"
                                placeholder="Project name"
                            >
                            <x-primary-button class="whitespace-nowrap">
                                {{ __('Add Project') }}
                            </x-primary-button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Task list --}}
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="font-semibold text-lg">Tasks</h3>

                    @if($selectedProject)
                        <a
                            href="{{ route('tasks.create', ['project_id' => $selectedProject->id]) }}"
                            class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition"
                        >
                            {{ __('Add Task') }}
                        </a>
                    @endif
                </div>

                @if (! $selectedProject)
                    <p class="text-gray-600">Create a project to start adding tasks.</p>
                @elseif ($tasks->isEmpty())
                    <p class="text-gray-600">No tasks for this project yet.</p>
                @else
                    <p class="text-sm text-gray-500 mb-3">
                        Drag and drop tasks to reorder them. Priority is highest at the top.
                    </p>

                    <ul id="task-list" class="divide-y divide-gray-200">
                        @foreach ($tasks as $task)
                            <li
                                class="flex items-center justify-between py-3 px-2 cursor-move bg-white hover:bg-gray-50"
                                draggable="true"
                                data-task-id="{{ $task->id }}"
                            >
                                <div class="flex items-center gap-3">
                                    <span class="text-sm text-gray-400 w-6 text-right">#{{ $loop->iteration }}</span>
                                    <span class="font-medium text-gray-800">{{ $task->name }}</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a
                                        href="{{ route('tasks.edit', $task) }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-800"
                                    >
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm text-red-600 hover:text-red-800">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    @if($selectedProject && $tasks->isNotEmpty())
        <script>
            const taskList = document.getElementById('task-list');
            if (taskList) {
                let draggedItem = null;

                taskList.querySelectorAll('li[draggable="true"]').forEach((item) => {
                    item.addEventListener('dragstart', (event) => {
                        draggedItem = item;
                        event.dataTransfer.effectAllowed = 'move';
                        item.classList.add('opacity-50');
                    });

                    item.addEventListener('dragend', () => {
                        if (draggedItem) {
                            draggedItem.classList.remove('opacity-50');
                        }
                        draggedItem = null;
                    });

                    item.addEventListener('dragover', (event) => {
                        event.preventDefault();
                        event.dataTransfer.dropEffect = 'move';
                    });

                    item.addEventListener('drop', (event) => {
                        event.preventDefault();
                        if (!draggedItem || draggedItem === item) {
                            return;
                        }

                        const rect = item.getBoundingClientRect();
                        const offset = event.clientY - rect.top;
                        const shouldInsertBefore = offset < rect.height / 2;

                        if (shouldInsertBefore) {
                            taskList.insertBefore(draggedItem, item);
                        } else {
                            taskList.insertBefore(draggedItem, item.nextSibling);
                        }

                        saveNewOrder();
                    });
                });

                function saveNewOrder() {
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const ids = Array.from(taskList.querySelectorAll('li[data-task-id]'))
                        .map((el) => el.getAttribute('data-task-id'));

                    fetch("{{ route('tasks.reorder') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ task_ids: ids }),
                    }).catch((error) => {
                        console.log(error);
                    });
                }
            }
        </script>
    @endif
</x-app-layout>
