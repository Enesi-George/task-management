<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Task') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tasks.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Task name')" />
                        <x-text-input
                            id="name"
                            name="name"
                            type="text"
                            class="mt-1 block w-full"
                            maxlength="255"
                            required
                            autofocus
                            value="{{ old('name') }}"
                        />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="project_id" :value="__('Project')" />
                        <select
                            id="project_id"
                            name="project_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required
                        >
                            <option value="" disabled {{ old('project_id', $selectedProjectId) ? '' : 'selected' }}>Select a project</option>
                            @foreach ($projects as $project)
                                <option
                                    value="{{ $project->id }}"
                                    @selected((int) old('project_id', $selectedProjectId) === $project->id)
                                >
                                    {{ $project->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('project_id')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a
                            href="{{ route('tasks.index', ['project_id' => $selectedProjectId]) }}"
                            class="text-sm text-gray-600 hover:text-gray-900"
                        >
                            Cancel
                        </a>

                        <x-primary-button>
                            {{ __('Save Task') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
