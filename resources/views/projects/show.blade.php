<x-app-layout>
    <x-slot name="title">{{ $project->name }}</x-slot>

    {{-- Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <nav class="flex items-center gap-1.5 text-sm text-zinc-400 mb-2">
                <a href="{{ route('projects.index') }}" class="hover:text-zinc-600 transition-colors">Projects</a>
                <span>/</span>
                <span class="text-zinc-600">{{ $project->name }}</span>
            </nav>
            <h1 class="text-2xl font-bold text-zinc-900">{{ $project->name }}</h1>
            @if ($project->description)
                <p class="mt-1 text-sm text-zinc-500 max-w-2xl">{{ $project->description }}</p>
            @endif
            <div class="mt-3 flex items-center gap-4 text-xs text-zinc-400">
                <span>Owner: <span class="text-zinc-600 font-medium">{{ $project->owner->name }}</span></span>
                @if ($project->start_date)
                    <span>Starts {{ $project->start_date->format('M j, Y') }}</span>
                @endif
                @if ($project->deadline)
                    <span class="{{ $project->deadline->isPast() ? 'text-red-500 font-medium' : '' }}">
                        Due {{ $project->deadline->format('M j, Y') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @can('update', $project)
                <a href="{{ route('projects.edit', $project) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-zinc-200 text-sm font-medium text-zinc-600 hover:bg-zinc-50 hover:border-zinc-300 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                    </svg>
                    Edit
                </a>
            @endcan
            <a href="{{ route('projects.issues.create', $project) }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                New issue
            </a>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-4 mb-6" x-data="issueSearch()">
        <form method="GET" action="{{ route('projects.show', $project) }}" id="filter-form">
            <div class="flex flex-wrap gap-3 items-end">
                {{-- Search --}}
                <div class="flex-1 min-w-48">
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search issues..."
                           x-model="searchTerm"
                           @input.debounce.400ms="submitSearch"
                           class="w-full rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                </div>

                {{-- Status --}}
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Status</label>
                    <select name="status" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 bg-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                        <option value="">All statuses</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In progress</option>
                        <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                {{-- Priority --}}
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Priority</label>
                    <select name="priority" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 bg-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                        <option value="">All priorities</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

                {{-- Tag --}}
                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1">Tag</label>
                    <select name="tag" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-200 px-3 py-2 text-sm text-zinc-700 bg-white focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
                        <option value="">All tags</option>
                        @foreach ($allTags as $tag)
                            <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>

                @if (request()->hasAny(['status', 'priority', 'tag', 'search']))
                    <a href="{{ route('projects.show', $project) }}"
                       class="px-3 py-2 rounded-lg border border-zinc-200 text-xs text-zinc-500 hover:text-zinc-700 hover:bg-zinc-50 transition-colors self-end">
                        Clear filters
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Issues list --}}
    @if ($issues->isEmpty())
        <div class="text-center py-20">
            <p class="text-sm text-zinc-500">No issues found. <a href="{{ route('projects.issues.create', $project) }}" class="text-emerald-600 hover:underline">Create one</a>.</p>
        </div>
    @else
        <div class="bg-white rounded-xl border border-zinc-200 shadow-sm overflow-hidden">
            <div class="divide-y divide-zinc-100">
                @foreach ($issues as $issue)
                    <a href="{{ route('projects.issues.show', [$project, $issue]) }}"
                       class="flex items-center gap-4 px-5 py-3.5 hover:bg-zinc-50 transition-colors group">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1">
                                <span class="text-sm font-medium text-zinc-900 truncate group-hover:text-emerald-600 transition-colors">
                                    {{ $issue->title }}
                                </span>
                                @foreach ($issue->tags as $tag)
                                    <span class="inline-flex items-center rounded-md px-1.5 py-0.5 text-xs font-medium"
                                          style="background-color: {{ $tag->color }}20; color: {{ $tag->color }}; border: 1px solid {{ $tag->color }}40">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                            </div>
                            <div class="flex items-center gap-2 text-xs text-zinc-400">
                                @if ($issue->due_date)
                                    <span class="{{ $issue->due_date->isPast() && $issue->status !== 'closed' ? 'text-red-500' : '' }}">
                                        Due {{ $issue->due_date->format('M j') }}
                                    </span>
                                    <span>&middot;</span>
                                @endif
                                <span>{{ $issue->comments->count() }} comment{{ $issue->comments->count() !== 1 ? 's' : '' }}</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            @include('partials.priority-badge', ['priority' => $issue->priority])
                            @include('partials.status-badge', ['status' => $issue->status])
                            @if ($issue->assignees->isNotEmpty())
                                <div class="flex -space-x-1.5">
                                    @foreach ($issue->assignees->take(3) as $user)
                                        <span title="{{ $user->name }}"
                                              class="h-6 w-6 rounded-full bg-emerald-100 text-emerald-700 text-xs font-semibold flex items-center justify-center ring-2 ring-white uppercase select-none">
                                            {{ substr($user->name, 0, 1) }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-6">
            {{ $issues->links() }}
        </div>
    @endif
</x-app-layout>

@push('scripts')
<script>
function issueSearch() {
    return {
        searchTerm: '{{ request('search') }}',
        submitSearch() {
            document.getElementById('filter-form').submit();
        }
    }
}
</script>
@endpush
