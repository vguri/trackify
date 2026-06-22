<x-app-layout>
    <x-slot name="title">Edit Issue</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
                <span>/</span>
                <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-600 transition-colors">{{ $project->name }}</a>
                <span>/</span>
                <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="hover:text-zinc-600 transition-colors truncate max-w-xs">{{ $issue->title }}</a>
                <span>/</span>
                <span class="text-zinc-600">Edit</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900">Edit issue</h1>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-6">
            <form method="POST" action="{{ route('projects.issues.update', [$project, $issue]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-zinc-700 mb-1.5">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $issue->title) }}"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('title') border-red-400 @enderror">
                    @error('title')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-700 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition resize-none @error('description') border-red-400 @enderror">{{ old('description', $issue->description) }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-zinc-700 mb-1.5">Status</label>
                        <select name="status" id="status"
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                            <option value="open" {{ old('status', $issue->status) === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ old('status', $issue->status) === 'in_progress' ? 'selected' : '' }}>In progress</option>
                            <option value="closed" {{ old('status', $issue->status) === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-zinc-700 mb-1.5">Priority</label>
                        <select name="priority" id="priority"
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                            <option value="low" {{ old('priority', $issue->priority) === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', $issue->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority', $issue->priority) === 'high' ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-zinc-700 mb-1.5">Due date</label>
                    <input type="date" name="due_date" id="due_date"
                           value="{{ old('due_date', $issue->due_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-100">
                    <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="text-sm text-zinc-500 hover:text-zinc-700 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Save changes
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-white rounded-xl border border-red-200 shadow-sm p-6">
            <h3 class="text-sm font-semibold text-zinc-900 mb-1">Danger zone</h3>
            <p class="text-sm text-zinc-500 mb-4">Deleting this issue will also remove all its comments.</p>
            <form method="POST" action="{{ route('projects.issues.destroy', [$project, $issue]) }}"
                  onsubmit="return confirm('Delete this issue? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-300 text-red-600 hover:bg-red-50 text-sm font-medium transition-colors">
                    Delete issue
                </button>
            </form>
        </div>
    </div>
</x-app-layout>
