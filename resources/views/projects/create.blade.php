<x-app-layout>
    <x-slot name="title">New Project</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-4">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                All projects
            </a>
            <nav class="flex items-center gap-1.5 text-sm text-zinc-500 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-300 transition-colors">Projects</a>
                <span>/</span>
                <span class="text-zinc-300">New project</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-100">Create project</h1>
            <p class="mt-1 text-sm text-zinc-500">Set up a new project for your team to track issues against.</p>
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <form method="POST" action="{{ route('projects.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-medium text-zinc-300 mb-1.5">
                        Project name <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}"
                           placeholder="e.g. Website redesign"
                           class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('name') ? 'border-red-500' : 'border-zinc-700' }}">
                    @error('name')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-300 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="3"
                              placeholder="What is this project about?"
                              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition resize-none">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="start_date" class="block text-sm font-medium text-zinc-300 mb-1.5">Start date</label>
                        <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('start_date')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="deadline" class="block text-sm font-medium text-zinc-300 mb-1.5">Deadline</label>
                        <input type="date" name="deadline" id="deadline" value="{{ old('deadline') }}"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('deadline')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center justify-between pt-2 border-t border-zinc-800">
                    <a href="{{ route('projects.index') }}" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create project
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
