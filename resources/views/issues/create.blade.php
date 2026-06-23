<x-app-layout>
    <x-slot name="title">New Issue</x-slot>

    <div class="max-w-2xl">
        <a href="{{ route('projects.show', $project) }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            {{ $project->name }}
        </a>

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-zinc-100">Create issue</h1>
            <p class="mt-1 text-sm text-zinc-500">in <span class="text-zinc-300">{{ $project->name }}</span></p>
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <form method="POST" action="{{ route('projects.issues.store', $project) }}" class="space-y-5">
                @csrf

                <div>
                    <label for="title" class="block text-sm font-medium text-zinc-300 mb-1.5">
                        Title <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title') }}"
                           placeholder="Short, descriptive title"
                           autofocus
                           class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('title') ? 'border-red-500' : 'border-zinc-700' }}">
                    @error('title')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-300 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="4"
                              placeholder="Describe the issue in detail…"
                              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition resize-none">{{ old('description') }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-zinc-300 mb-1.5">Status</label>
                        <select name="status" id="status"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <option value="open"        {{ old('status', 'open')        === 'open'        ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ old('status')                === 'in_progress' ? 'selected' : '' }}>In progress</option>
                            <option value="closed"      {{ old('status')                === 'closed'      ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div>
                        <label for="priority" class="block text-sm font-medium text-zinc-300 mb-1.5">Priority</label>
                        <select name="priority" id="priority"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <option value="low"    {{ old('priority')            === 'low'    ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high"   {{ old('priority')            === 'high'   ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-zinc-300 mb-1.5">Due date</label>
                    <input type="date" name="due_date" id="due_date" value="{{ old('due_date') }}"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                    @error('due_date')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Tags --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Tags</label>
                    @if ($allTags->isEmpty())
                        <p class="text-xs text-zinc-500">No tags yet. <a href="{{ route('tags.index') }}" class="text-emerald-400 hover:underline">Create tags</a> first.</p>
                    @else
                        <div class="flex flex-wrap gap-2">
                            @foreach ($allTags as $tag)
                                <label class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 cursor-pointer border transition-all
                                    {{ in_array($tag->id, old('tag_ids', [])) ? 'border-transparent' : 'border-zinc-700 hover:border-zinc-500' }}"
                                    style="{{ in_array($tag->id, old('tag_ids', [])) ? "background-color:{$tag->color}25;border-color:{$tag->color}60" : '' }}">
                                    <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}"
                                           class="sr-only"
                                           {{ in_array($tag->id, old('tag_ids', [])) ? 'checked' : '' }}
                                           onchange="toggleTagPill(this)">
                                    <span class="h-2 w-2 rounded-full" style="background-color:{{ $tag->color }}"></span>
                                    <span class="text-xs font-medium" style="color:{{ $tag->color }}">{{ $tag->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        <p class="mt-2 text-xs text-zinc-500">Click tags to select them. <a href="{{ route('tags.index') }}" class="text-emerald-400 hover:underline" target="_blank">Manage tags</a></p>
                    @endif
                    @error('tag_ids')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Assignees --}}
                @if ($allUsers->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Assign to</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($allUsers as $user)
                            <label class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 cursor-pointer border border-zinc-700 hover:border-zinc-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-900/20">
                                <input type="checkbox" name="assignee_ids[]" value="{{ $user->id }}"
                                       class="sr-only"
                                       {{ in_array($user->id, old('assignee_ids', [])) ? 'checked' : '' }}>
                                <span class="h-6 w-6 rounded-full text-xs font-bold flex items-center justify-center uppercase shrink-0"
                                      style="background-color:{{ $user->avatar_color ?? '#10b981' }}22;color:{{ $user->avatar_color ?? '#10b981' }}">
                                    {{ $user->initials() }}
                                </span>
                                <span class="text-xs font-medium text-zinc-300">{{ $user->name }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                @endif

                <div class="flex items-center justify-between pt-2 border-t border-zinc-800">
                    <a href="{{ route('projects.show', $project) }}" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create issue
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    document.querySelectorAll('input[name="tag_ids[]"]').forEach(cb => {
        const label = cb.closest('label');
        const dot   = label.querySelector('span[style]');
        const color = dot ? dot.style.backgroundColor : '#10b981';
        const apply = () => {
            if (cb.checked) {
                label.style.backgroundColor = color.replace('rgb', 'rgba').replace(')', ', 0.15)');
                label.style.borderColor     = color.replace('rgb', 'rgba').replace(')', ', 0.5)');
            } else {
                label.style.backgroundColor = '';
                label.style.borderColor     = '';
            }
        };
        apply();
        cb.addEventListener('change', apply);
    });
    </script>
    @endpush
</x-app-layout>
