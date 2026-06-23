<x-app-layout>
    <x-slot name="title">{{ $project->name }}</x-slot>

    {{-- Back + Header --}}
    <div class="flex items-start justify-between mb-6">
        <div>
            <a href="{{ route('projects.index') }}"
               class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-3">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
                </svg>
                All projects
            </a>
            <h1 class="text-2xl font-bold text-zinc-100">{{ $project->name }}</h1>
            @if ($project->description)
                <p class="mt-1 text-sm text-zinc-400 max-w-2xl">{{ $project->description }}</p>
            @endif
            <div class="mt-3 flex items-center gap-4 text-xs text-zinc-500">
                <span>Owner: <span class="text-zinc-300 font-medium">{{ $project->owner->name }}</span></span>
                @if ($project->start_date)
                    <span>Starts {{ $project->start_date->format('M j, Y') }}</span>
                @endif
                @if ($project->deadline)
                    <span class="{{ $project->deadline->isPast() ? 'text-red-400 font-medium' : '' }}">
                        Due {{ $project->deadline->format('M j, Y') }}
                    </span>
                @endif
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            @can('update', $project)
                <a href="{{ route('projects.edit', $project) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-zinc-700 text-sm font-medium text-zinc-300 hover:bg-zinc-800 hover:border-zinc-600 transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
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

    {{-- Team panel (shown when there are assignees) --}}
    @if ($teamMembers->isNotEmpty())
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-4 mb-5">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-xs font-semibold text-zinc-500 uppercase tracking-wider shrink-0">Team on this project</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($teamMembers as $member)
                        <a href="{{ route('users.show', $member) }}"
                           class="group flex items-center gap-2 rounded-lg border border-zinc-800 bg-zinc-950 px-2.5 py-1.5 hover:border-zinc-700 hover:bg-zinc-800 transition-all">
                            <span class="h-6 w-6 rounded-full text-xs font-bold flex items-center justify-center uppercase shrink-0"
                                  style="background-color:{{ $member->avatar_color ?? '#10b981' }}22;color:{{ $member->avatar_color ?? '#10b981' }}">
                                {{ $member->initials() }}
                            </span>
                            <span class="text-xs font-medium text-zinc-300 group-hover:text-zinc-100 transition-colors">{{ $member->name }}</span>
                            @if ($member->job_title)
                                <span class="text-xs text-zinc-600">{{ $member->job_title }}</span>
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-4 mb-5"
         x-data="{ searchTerm: '{{ addslashes(request('search', '')) }}', submit() { document.getElementById('filter-form').submit(); } }">
        <form method="GET" action="{{ route('projects.show', $project) }}" id="filter-form">
            <div class="flex flex-wrap gap-3 items-end">

                <div class="flex-1 min-w-48">
                    <label class="block text-xs font-medium text-zinc-500 mb-1.5">Search</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search issues…"
                           x-model="searchTerm"
                           @input.debounce.400ms="submit()"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1.5">Status</label>
                    <select name="status" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:outline-none transition">
                        <option value="">All statuses</option>
                        <option value="open"        {{ request('status') === 'open'        ? 'selected' : '' }}>Open</option>
                        <option value="in_progress" {{ request('status') === 'in_progress' ? 'selected' : '' }}>In progress</option>
                        <option value="closed"      {{ request('status') === 'closed'      ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1.5">Priority</label>
                    <select name="priority" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:outline-none transition">
                        <option value="">All priorities</option>
                        <option value="high"   {{ request('priority') === 'high'   ? 'selected' : '' }}>High</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="low"    {{ request('priority') === 'low'    ? 'selected' : '' }}>Low</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-zinc-500 mb-1.5">Tag</label>
                    <select name="tag" onchange="this.form.submit()"
                            class="rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:outline-none transition">
                        <option value="">All tags</option>
                        @foreach ($allTags as $tag)
                            <option value="{{ $tag->id }}" {{ request('tag') == $tag->id ? 'selected' : '' }}>{{ $tag->name }}</option>
                        @endforeach
                    </select>
                </div>

                @if (request()->hasAny(['status', 'priority', 'tag', 'search']))
                    <a href="{{ route('projects.show', $project) }}"
                       class="px-3 py-2 rounded-lg border border-zinc-700 text-xs text-zinc-400 hover:text-zinc-200 hover:bg-zinc-800 transition-colors self-end">
                        Clear
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Issues list --}}
    @if ($issues->isEmpty())
        <div class="text-center py-20">
            <p class="text-sm text-zinc-500">No issues found.
                <a href="{{ route('projects.issues.create', $project) }}" class="text-emerald-400 hover:underline">Create one</a>.
            </p>
        </div>
    @else
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 overflow-hidden">
            <div class="divide-y divide-zinc-800">
                @foreach ($issues as $issue)
                    <a href="{{ route('projects.issues.show', [$project, $issue]) }}"
                       class="flex items-center gap-4 px-5 py-4 hover:bg-zinc-800/50 transition-colors group">

                        {{-- Left: title + meta --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-medium text-zinc-100 truncate group-hover:text-emerald-400 transition-colors mb-1.5">
                                {{ $issue->title }}
                            </p>
                            <div class="flex items-center gap-2 flex-wrap">
                                @foreach ($issue->tags as $tag)
                                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-0.5 text-xs font-medium"
                                          style="background-color:{{ $tag->color }}18;color:{{ $tag->color }}">
                                        {{ $tag->name }}
                                    </span>
                                @endforeach
                                @if ($issue->status === 'closed')
                                    <span class="text-xs text-emerald-600">Completed</span>
                                    <span class="text-zinc-700">&middot;</span>
                                @elseif ($issue->due_date)
                                    <span class="text-xs {{ $issue->due_date->isPast() ? 'text-red-400' : 'text-zinc-500' }}">
                                        Due {{ $issue->due_date->format('M j') }}
                                    </span>
                                    <span class="text-zinc-700">&middot;</span>
                                @endif
                                <span class="text-xs text-zinc-500">
                                    {{ $issue->comments_count }} {{ Str::plural('comment', $issue->comments_count) }}
                                </span>
                            </div>
                        </div>

                        {{-- Right: badges + assignee avatars with tooltip --}}
                        <div class="flex items-center gap-2 shrink-0">
                            @include('partials.priority-badge', ['priority' => $issue->priority])
                            @include('partials.status-badge',   ['status'   => $issue->status])
                            @if ($issue->assignees->isNotEmpty())
                                <div class="flex -space-x-1.5">
                                    @foreach ($issue->assignees->take(3) as $user)
                                        <div class="relative group/avatar" onclick="event.preventDefault()">
                                            @if ($user->avatarUrl())
                                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                                                     class="h-6 w-6 rounded-full object-cover ring-2 ring-zinc-900 cursor-default">
                                            @else
                                                <span class="h-6 w-6 rounded-full text-xs font-bold flex items-center justify-center ring-2 ring-zinc-900 uppercase select-none cursor-default"
                                                      style="background-color:{{ $user->avatar_color ?? '#10b981' }}22;color:{{ $user->avatar_color ?? '#10b981' }}">
                                                    {{ substr($user->name, 0, 1) }}
                                                </span>
                                            @endif
                                            <div class="absolute bottom-full right-0 mb-2 hidden group-hover/avatar:block z-10 pointer-events-none">
                                                <div class="bg-zinc-800 border border-zinc-700 rounded-lg px-2.5 py-1.5 shadow-lg whitespace-nowrap">
                                                    <p class="text-xs font-semibold text-zinc-100">{{ $user->name }}</p>
                                                    @if ($user->job_title)
                                                        <p class="text-xs text-zinc-400">{{ $user->job_title }}</p>
                                                    @endif
                                                </div>
                                                <div class="w-2 h-2 bg-zinc-800 border-b border-r border-zinc-700 rotate-45 ml-auto mr-2 -mt-1"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if ($issue->assignees->count() > 3)
                                        <span class="h-6 w-6 rounded-full bg-zinc-700 text-zinc-400 text-xs font-bold flex items-center justify-center ring-2 ring-zinc-900 select-none">
                                            +{{ $issue->assignees->count() - 3 }}
                                        </span>
                                    @endif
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
