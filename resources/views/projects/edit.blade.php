<x-app-layout>
    <x-slot name="title">Edit {{ $project->name }}</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('projects.show', $project) }}"
               class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-4">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back to project
            </a>
            <nav class="flex items-center gap-1.5 text-sm text-zinc-500 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-300 transition-colors">Projects</a>
                <span>/</span>
                <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-300 transition-colors">{{ $project->name }}</a>
                <span>/</span>
                <span class="text-zinc-300">Edit</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-100">Edit project</h1>
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <form method="POST" action="{{ route('projects.update', $project) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-300 mb-1.5">
                        Project name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name', $project->name) }}"
                           class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('name') ? 'border-red-500' : 'border-zinc-700' }}">
                    @error('name')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-300 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition resize-none">{{ old('description', $project->description) }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-300 mb-1.5">Start date</label>
                        <input type="date" name="start_date" id="start_date"
                               value="{{ old('start_date', $project->start_date?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('start_date')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-zinc-300 mb-1.5">Deadline</label>
                        <input type="date" name="deadline" id="deadline"
                               value="{{ old('deadline', $project->deadline?->format('Y-m-d')) }}"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('deadline')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-800">
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Save changes
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-zinc-900 rounded-xl border border-red-900/50 p-6">
            <h3 class="text-sm font-semibold text-zinc-100 mb-1">Danger zone</h3>
            <p class="text-sm text-zinc-500 mb-4">Deleting a project will permanently remove all its issues and comments.</p>
            <form method="POST" action="{{ route('projects.destroy', $project) }}"
                  onsubmit="return confirm('Delete this project and all its issues? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-800 text-red-400 hover:bg-red-900/30 text-sm font-medium transition-colors">
                    Delete project
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
