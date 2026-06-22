<x-app-layout>
    <x-slot name="title">Edit {{ $project->name }}</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
                <span>/</span>
                <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-600 transition-colors">{{ $project->name }}</a>
                <span>/</span>
                <span class="text-zinc-600">Edit</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900">Edit project</h1>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-6">
            <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">
                        Project name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('name') border-red-400 @enderror">
                    @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-700 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition resize-none @error('description') border-red-400 @enderror">{{ old('description', $project->description) }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-700 mb-1.5">Start date</label>
                        <input type="date" name="start_date" id="start_date"
                               value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('start_date') border-red-400 @enderror">
                        @error('start_date')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-zinc-700 mb-1.5">Deadline</label>
                        <input type="date" name="deadline" id="deadline"
                               value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('deadline') border-red-400 @enderror">
                        @error('deadline')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-100">
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-zinc-500 hover:text-zinc-700 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Save changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Danger zone --}}
        <div class="mt-6 bg-white rounded-xl border border-red-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-zinc-900 mb-1">Danger zone</h3>
            <p class="text-sm text-zinc-500 mb-4">Deleting a project will permanently remove all its issues and comments.</p>
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                  onsubmit="return confirm('Delete this project and all its issues? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-300 text-red-600 hover:bg-red-50 text-sm font-medium transition-colors">
                    Delete project
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
