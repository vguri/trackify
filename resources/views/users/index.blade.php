<x-app-layout>
    <x-slot name="title">Team</x-slot>

    <div class="mb-8">
        <h1 class="text-2xl font-bold text-zinc-100">Team</h1>
        <p class="mt-1 text-sm text-zinc-500">{{ $byDepartment->flatten()->count() }} members across {{ $byDepartment->count() }} {{ Str::plural('department', $byDepartment->count()) }}</p>
    </div>

    <div class="space-y-8">
        @foreach ($byDepartment as $department => $members)
            <div>
                <div class="flex items-center gap-3 mb-4">
                    <h2 class="text-xs font-semibold text-zinc-500 uppercase tracking-wider">{{ $department ?: 'General' }}</h2>
                    <div class="flex-1 h-px bg-zinc-800"></div>
                    <span class="text-xs text-zinc-600">{{ $members->count() }} {{ Str::plural('member', $members->count()) }}</span>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($members as $user)
                        <a href="{{ route('users.show', $user) }}"
                           class="group bg-zinc-900 rounded-xl border border-zinc-800 p-5 hover:border-zinc-700 hover:bg-zinc-800/60 transition-all flex items-start gap-4">

                            {{-- Avatar --}}
                            @if ($user->avatarUrl())
                                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                                     class="h-11 w-11 rounded-xl object-cover ring-1 ring-zinc-700 shrink-0">
                            @else
                                <div class="h-11 w-11 rounded-xl text-base font-bold flex items-center justify-center uppercase shrink-0"
                                     style="background-color:{{ $user->avatar_color ?? '#10b981' }}20;color:{{ $user->avatar_color ?? '#10b981' }}">
                                    {{ $user->initials() }}
                                </div>
                            @endif

                            {{-- Info --}}
                            <div class="flex-1 min-w-0">
                                <p class="font-semibold text-zinc-100 truncate group-hover:text-emerald-400 transition-colors">
                                    {{ $user->name }}
                                </p>
                                @if ($user->job_title)
                                    <p class="text-xs text-zinc-400 mt-0.5 truncate">{{ $user->job_title }}</p>
                                @endif
                                <p class="text-xs text-zinc-600 mt-0.5 truncate">{{ $user->email }}</p>

                                <div class="flex items-center gap-3 mt-3 text-xs text-zinc-500">
                                    <span>
                                        <span class="font-medium text-zinc-300">{{ $user->projects_count }}</span>
                                        {{ Str::plural('project', $user->projects_count) }}
                                    </span>
                                    <span class="text-zinc-700">&middot;</span>
                                    <span>
                                        <span class="font-medium text-zinc-300">{{ $user->assigned_issues_count }}</span>
                                        {{ Str::plural('issue', $user->assigned_issues_count) }}
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</x-app-layout>
