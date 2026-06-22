<x-app-layout>
    <x-slot name="title">New Issue</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
                <span>/</span>
                <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-600 transition-colors">{{ $project->name }}</a>
                <span>/</span>
                <span class="text-zinc-600">New issue</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900">Create issue</h1>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-6">
            <form method="POST" action="{{ route('projects.issues.store', $project) }}" class="space-y-5">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-zinc-700 mb-1.5">
                        Title <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                           placeholder="Short, descriptive title"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('title') border-red-400 @enderror">
                    @error('title')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-700 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Describe the issue in detail..."
                              class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition resize-none @error('description') border-red-400 @enderror">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-zinc-700 mb-1.5">Status</label>
                        <select name="status" id="status"
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('status') border-red-400 @enderror">
                            <option value="open" {{ old('status') === 'open' ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ old('status') === 'in_progress' ? 'selected' : '' }}>In progress</option>
                            <option value="closed" {{ old('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>
                        @error('status')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="priority" class="block text-sm font-medium text-zinc-700 mb-1.5">Priority</label>
                        <select name="priority" id="priority"
                                class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-700 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('priority') border-red-400 @enderror">
                            <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High</option>
                        </select>
                        @error('priority')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-zinc-700 mb-1.5">Due date</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}"
                           class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('due_date') border-red-400 @enderror">
                    @error('due_date')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-100">
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-zinc-500 hover:text-zinc-700 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create issue
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
