<x-app-layout>
    <x-slot name="title">{{ $user->name }}</x-slot>

    <div class="max-w-3xl">
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center gap-1.5 text-sm text-zinc-500 hover:text-zinc-300 transition-colors mb-6">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Team
        </a>

        {{-- Profile card --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6 mb-6">
            <div class="flex items-start gap-5">
                @if ($user->avatarUrl())
                    <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                         class="h-16 w-16 rounded-2xl object-cover ring-2 ring-zinc-700 shrink-0">
                @else
                    <div class="h-16 w-16 rounded-2xl text-xl font-bold flex items-center justify-center uppercase shrink-0"
                         style="background-color:{{ $user->avatar_color ?? '#10b981' }}20;color:{{ $user->avatar_color ?? '#10b981' }}">
                        {{ $user->initials() }}
                    </div>
                @endif
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-3">
                        <h1 class="text-2xl font-bold text-zinc-100">{{ $user->name }}</h1>
                        @if (auth()->id() === $user->id)
                            <a href="{{ route('profile.edit') }}"
                               class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-zinc-700 text-xs font-medium text-zinc-400 hover:text-zinc-100 hover:border-zinc-600 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10"/>
                                </svg>
                                Edit profile
                            </a>
                        @endif
                    </div>
                    @if ($user->job_title)
                        <p class="text-sm text-zinc-400 mt-0.5">{{ $user->job_title }}</p>
                    @endif
                    @if ($user->department)
                        <span class="inline-flex items-center mt-2 rounded-full px-2.5 py-0.5 text-xs font-medium bg-zinc-800 text-zinc-400">
                            {{ $user->department }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-6 pt-5 border-t border-zinc-800">
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-100">{{ $user->projects_count }}</p>
                    <p class="text-xs text-zinc-500 mt-0.5">{{ Str::plural('Project', $user->projects_count) }}</p>
                </div>
                <div class="text-center border-x border-zinc-800">
                    <p class="text-2xl font-bold text-zinc-100">{{ $user->assigned_issues_count }}</p>
                    <p class="text-xs text-zinc-500 mt-0.5">{{ Str::plural('Issue', $user->assigned_issues_count) }} assigned</p>
                </div>
                <div class="text-center">
                    <p class="text-2xl font-bold text-zinc-100">
                        {{ $recentIssues->where('status', 'closed')->count() }}
                    </p>
                    <p class="text-xs text-zinc-500 mt-0.5">Closed (recent)</p>
                </div>
            </div>
        </div>

        {{-- Contact info --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-5 mb-6">
            <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider mb-4">Contact</h2>
            <div class="space-y-3">
                <div class="flex items-center gap-3">
                    <svg class="h-4 w-4 text-zinc-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                    <a href="mailto:{{ $user->email }}" class="text-sm text-zinc-300 hover:text-emerald-400 transition-colors">{{ $user->email }}</a>
                </div>
                @if ($user->department)
                    <div class="flex items-center gap-3">
                        <svg class="h-4 w-4 text-zinc-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                        <span class="text-sm text-zinc-300">{{ $user->department }}</span>
                    </div>
                @endif
                @if ($user->job_title)
                    <div class="flex items-center gap-3">
                        <svg class="h-4 w-4 text-zinc-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 14.15v4.25c0 1.094-.787 2.036-1.872 2.18-2.087.277-4.216.42-6.378.42s-4.291-.143-6.378-.42c-1.085-.144-1.872-1.086-1.872-2.18v-4.25m16.5 0a2.18 2.18 0 00.75-1.661V8.706c0-1.081-.768-2.015-1.837-2.175a48.114 48.114 0 00-3.413-.387m4.5 8.006c-.194.165-.42.295-.673.38A23.978 23.978 0 0112 15.75c-2.648 0-5.195-.429-7.577-1.22a2.016 2.016 0 01-.673-.38m0 0A2.18 2.18 0 013 12.489V8.706c0-1.081.768-2.015 1.837-2.175a48.111 48.111 0 013.413-.387m7.5 0V5.25A2.25 2.25 0 0013.5 3h-3a2.25 2.25 0 00-2.25 2.25v.894m7.5 0a48.667 48.667 0 00-7.5 0M12 12.75h.008v.008H12v-.008z"/>
                        </svg>
                        <span class="text-sm text-zinc-300">{{ $user->job_title }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Recent issues --}}
        @if ($recentIssues->isNotEmpty())
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 overflow-hidden">
                <div class="px-5 py-4 border-b border-zinc-800">
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">Assigned issues</h2>
                </div>
                <div class="divide-y divide-zinc-800">
                    @foreach ($recentIssues as $issue)
                        <a href="{{ route('projects.issues.show', [$issue->project, $issue]) }}"
                           class="flex items-center gap-4 px-5 py-3.5 hover:bg-zinc-800/50 transition-colors group">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-zinc-200 truncate group-hover:text-emerald-400 transition-colors">
                                    {{ $issue->title }}
                                </p>
                                <p class="text-xs text-zinc-500 mt-0.5">{{ $issue->project->name }}</p>
                            </div>
                            <div class="flex items-center gap-2 shrink-0">
                                @include('partials.priority-badge', ['priority' => $issue->priority])
                                @include('partials.status-badge',   ['status'   => $issue->status])
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-8 text-center">
                <p class="text-sm text-zinc-500">No issues assigned yet.</p>
            </div>
        @endif
    </div>
</x-app-layout>
