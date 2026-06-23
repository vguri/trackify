<x-app-layout>
    <x-slot name="title">Tags</x-slot>

    <div class="max-w-2xl">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-2xl font-bold text-zinc-100">Tags</h1>
                <p class="mt-1 text-sm text-zinc-500">Manage labels used to categorize issues.</p>
            </div>
        </div>

        {{-- Create tag form --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6 mb-6">
            <h2 class="text-sm font-semibold text-zinc-300 mb-4">Create a new tag</h2>
            <form method="POST" action="{{ route('tags.store') }}">
                @csrf
                <div class="flex gap-3 items-end">
                    <div class="flex-1">
                        <label for="name" class="block text-xs font-medium text-zinc-500 mb-1.5">Tag name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               placeholder="e.g. bug, enhancement, docs"
                               class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('name') ? 'border-red-500' : 'border-zinc-700' }}">
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="color" class="block text-xs font-medium text-zinc-500 mb-1.5">Color</label>
                        <input type="color" name="color" id="color" value="{{ old('color', '#10b981') }}"
                               class="h-10 w-16 rounded-lg border border-zinc-700 bg-zinc-800 px-1 py-1 cursor-pointer">
                        @error('color')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create
                    </button>
                </div>
            </form>
        </div>

        {{-- Tags list --}}
        @if ($tags->isEmpty())
            <div class="text-center py-16 bg-zinc-900 rounded-xl border border-zinc-800">
                <p class="text-sm text-zinc-500">No tags yet. Create one above.</p>
            </div>
        @else
            <div class="bg-zinc-900 rounded-xl border border-zinc-800 overflow-hidden">
                <div class="divide-y divide-zinc-800">
                    @foreach ($tags as $tag)
                        <div class="flex items-center gap-4 px-5 py-3.5">
                            <span class="h-3 w-3 rounded-full shrink-0" style="background-color: {{ $tag->color }}"></span>
                            <span class="flex-1 text-sm font-medium text-zinc-200">{{ $tag->name }}</span>
                            <span class="text-xs text-zinc-600">
                                {{ $tag->issues_count }} issue{{ $tag->issues_count !== 1 ? 's' : '' }}
                            </span>
                            <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset"
                                  style="background-color: {{ $tag->color }}18; color: {{ $tag->color }}; --tw-ring-color: {{ $tag->color }}35">
                                {{ $tag->name }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="mt-6">
                {{ $tags->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
