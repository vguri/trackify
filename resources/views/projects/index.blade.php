<x-app-layout>
    <x-slot name="title">Projects</x-slot>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Projects</h1>
            <p class="mt-1 text-sm text-zinc-500">{{ $projects->total() }} project{{ $projects->total() !== 1 ? 's' : '' }} total</p>
        </div>
        <a href="{{ route('projects.create') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
            </svg>
            New project
        </a>
    </div>

    @if ($projects->isEmpty())
        <div class="text-center py-24">
            <div class="mx-auto h-14 w-14 rounded-xl bg-zinc-100 flex items-center justify-center mb-4">
                <svg class="h-7 w-7 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                </svg>
            </div>
            <h3 class="text-base font-semibold text-zinc-900 mb-1">No projects yet</h3>
            <p class="text-sm text-zinc-500 mb-6">Get started by creating your first project.</p>
            <a href="{{ route('projects.create') }}" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                Create project
            </a>
        </div>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($projects as $project)
                <a href="{{ route('projects.show', $project) }}"
                   class="group bg-white rounded-xl border border-zinc-200 p-5 shadow-sm hover:shadow-md hover:border-zinc-300 transition-all">
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-zinc-900 truncate group-hover:text-emerald-600 transition-colors">
                                {{ $project->name }}
                            </h3>
                            <p class="text-xs text-zinc-400 mt-0.5">by {{ $project->owner->name }}</p>
                        </div>
                        <span class="ml-3 inline-flex items-center gap-1 rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-600">
                            {{ $project->issues_count }} issue{{ $project->issues_count !== 1 ? 's' : '' }}
                        </span>
                    </div>

                    @if ($project->description)
                        <p class="text-sm text-zinc-500 line-clamp-2 mb-4">{{ $project->description }}</p>
                    @endif

                    <div class="flex items-center gap-4 text-xs text-zinc-400 mt-auto pt-3 border-t border-zinc-100">
                        @if ($project->deadline)
                            <span class="flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 9v7.5"/>
                                </svg>
                                Due {{ $project->deadline->format('M j, Y') }}
                            </span>
                        @endif
                        <span class="flex items-center gap-1 ml-auto">
                            Created {{ $project->created_at->diffForHumans() }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $projects->links() }}
        </div>
    @endif
</x-app-layout>
