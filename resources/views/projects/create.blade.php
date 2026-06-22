<x-app-layout>
    <x-slot name="title">New Project</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
                <span>/</span>
                <span class="text-zinc-600">New project</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900">Create project</h1>
            <p class="mt-1 text-sm text-zinc-500">Set up a new project for your team to track issues against.</p>
        </div>

        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-6">
            <form method="POST" action="{{ route('projects.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">
                        Project name <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           placeholder="e.g. Website redesign"
                           class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('name') ? 'border-red-400' : 'border-zinc-300' }}">
                    @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-700 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3"
                              placeholder="What is this project about?"
                              class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition resize-none">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-700 mb-1.5">Start date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                        @error('start_date')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-zinc-700 mb-1.5">Deadline</label>
                        <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                        @error('deadline')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-100">
                    <a href="{{ route('projects.index') }}" class="text-sm text-zinc-500 hover:text-zinc-700 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create project
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
