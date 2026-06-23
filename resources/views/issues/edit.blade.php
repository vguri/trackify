<x-app-layout>
    <x-slot name="title">Edit Issue</x-slot>

    <div class="max-w-2xl">
        <div class="mb-8">
            <a href="{{ route('projects.issues.show', [$project, $issue]) }}"
               class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-4">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                Back to issue
            </a>
            <nav class="flex items-center gap-1.5 text-sm text-zinc-500 mb-4">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-300 transition-colors">Projects</a>
                <span>/</span>
                <a href="{{ route('projects.show', $project) }}" class="hover:text-zinc-300 transition-colors">{{ $project->name }}</a>
                <span>/</span>
                <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="hover:text-zinc-300 transition-colors truncate max-w-xs">{{ $issue->title }}</a>
                <span>/</span>
                <span class="text-zinc-300">Edit</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-100">Edit issue</h1>
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <form method="POST" action="{{ route('projects.issues.update', [$project, $issue]) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="title" class="block text-sm font-medium text-zinc-300 mb-1.5">
                        Title <span class="text-red-400">*</span>
                    </label>
                    <input type="text" name="title" id="title" value="{{ old('title', $issue->title) }}"
                           class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('title') ? 'border-red-500' : 'border-zinc-700' }}">
                    @error('title')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-zinc-300 mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="4"
                              class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition resize-none">{{ old('description', $issue->description) }}</textarea>
                    @error('description')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="status" class="block text-sm font-medium text-zinc-300 mb-1.5">Status</label>
                        <select name="status" id="status"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <option value="open"        {{ old('status', $issue->status) === 'open'        ? 'selected' : '' }}>Open</option>
                            <option value="in_progress" {{ old('status', $issue->status) === 'in_progress' ? 'selected' : '' }}>In progress</option>
                            <option value="closed"      {{ old('status', $issue->status) === 'closed'      ? 'selected' : '' }}>Closed</option>
                        </select>
                    </div>
                    <div>
                        <label for="priority" class="block text-sm font-medium text-zinc-300 mb-1.5">Priority</label>
                        <select name="priority" id="priority"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <option value="low"    {{ old('priority', $issue->priority) === 'low'    ? 'selected' : '' }}>Low</option>
                            <option value="medium" {{ old('priority', $issue->priority) === 'medium' ? 'selected' : '' }}>Medium</option>
                            <option value="high"   {{ old('priority', $issue->priority) === 'high'   ? 'selected' : '' }}>High</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-zinc-300 mb-1.5">Due date</label>
                    <input type="date" name="due_date" id="due_date"
                           value="{{ old('due_date', $issue->due_date?->format('Y-m-d')) }}"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                </div>

                {{-- Tags --}}
                @if ($allTags->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Tags</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($allTags as $tag)
                            @php $checked = in_array($tag->id, old('tag_ids', $issue->tags->pluck('id')->toArray())); @endphp
                            <label class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 cursor-pointer border transition-all tag-pill {{ $checked ? 'border-transparent' : 'border-zinc-700 hover:border-zinc-500' }}"
                                   data-color="{{ $tag->color }}"
                                   style="{{ $checked ? "background-color:{$tag->color}25;border-color:{$tag->color}60" : '' }}">
                                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}"
                                       class="sr-only" {{ $checked ? 'checked' : '' }}
                                       onchange="toggleEditTagPill(this)">
                                <span class="h-2 w-2 rounded-full" style="background-color:{{ $tag->color }}"></span>
                                <span class="text-xs font-medium" style="color:{{ $tag->color }}">{{ $tag->name }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('tag_ids')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                @endif

                {{-- Assignees --}}
                @if ($allUsers->isNotEmpty())
                <div>
                    <label class="block text-sm font-medium text-zinc-300 mb-2">Assign to</label>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($allUsers as $user)
                            <label class="inline-flex items-center gap-2 rounded-lg px-3 py-1.5 cursor-pointer border border-zinc-700 hover:border-zinc-500 transition-all has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-900/20">
                                <input type="checkbox" name="assignee_ids[]" value="{{ $user->id }}"
                                       class="sr-only"
                                       {{ in_array($user->id, old('assignee_ids', $issue->assignees->pluck('id')->toArray())) ? 'checked' : '' }}>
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
                    <a href="{{ route('projects.issues.show', [$project, $issue]) }}" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">Cancel</a>
                    <button type="submit"
                        class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Save changes
                    </button>
                </div>
            </form>
        </div>

        <div class="mt-6 bg-zinc-900 rounded-xl border border-red-900/50 p-6">
            <h3 class="text-sm font-semibold text-zinc-100 mb-1">Danger zone</h3>
            <p class="text-sm text-zinc-500 mb-4">Deleting this issue will also remove all its comments.</p>
            <form method="POST" action="{{ route('projects.issues.destroy', [$project, $issue]) }}"
                  onsubmit="return confirm('Delete this issue? This cannot be undone.')">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="px-4 py-2 rounded-lg border border-red-800 text-red-400 hover:bg-red-900/30 text-sm font-medium transition-colors">
                    Delete issue
                </button>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
    function toggleEditTagPill(cb) {
        const label = cb.closest('label');
        const color = label.dataset.color;
        label.style.backgroundColor = cb.checked ? color + '25' : '';
        label.style.borderColor     = cb.checked ? color + '60' : '';
    }
    document.querySelectorAll('.tag-pill input[type="checkbox"]').forEach(cb => {
        cb.addEventListener('change', () => toggleEditTagPill(cb));
    });
    </script>
    @endpush
</x-app-layout>
