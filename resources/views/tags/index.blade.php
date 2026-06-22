<x-app-layout>
    <x-slot name="title">Tags</x-slot>

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-zinc-900">Tags</h1>
            <p class="mt-1 text-sm text-zinc-500">{{ $tags->total() }} tag{{ $tags->total() !== 1 ? 's' : '' }} total</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">

        {{-- Create tag form --}}
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl border border-zinc-200 shadow-sm p-5 sticky top-20">
                <h2 class="text-sm font-semibold text-zinc-900 mb-4">Create a new tag</h2>
                <form method="POST" action="{{ route('tags.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">
                            Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               placeholder="e.g. bug, feature, docs"
                               class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition @error('name') border-red-400 @enderror">
                        @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="color" class="block text-sm font-medium text-zinc-700 mb-1.5">Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="color" id="color" value="{{ old('color', '#10b981') }}"
                                   class="h-9 w-14 rounded-lg border border-zinc-300 cursor-pointer p-0.5 @error('color') border-red-400 @enderror">
                            <input type="text" id="color-hex" value="{{ old('color', '#10b981') }}"
                                   placeholder="#10b981"
                                   class="flex-1 rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 placeholder-zinc-400 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition"
                                   oninput="syncColor(this.value)">
                        </div>
                        @error('color')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit"
                        class="w-full px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Create tag
                    </button>
                </form>
            </div>
        </div>

        {{-- Tags list --}}
        <div class="lg:col-span-2">
            @if ($tags->isEmpty())
                <div class="text-center py-20">
                    <p class="text-sm text-zinc-500">No tags yet. Create your first one.</p>
                </div>
            @else
                <div class="bg-white rounded-xl border border-zinc-200 shadow-sm overflow-hidden">
                    <div class="divide-y divide-zinc-100">
                        @foreach ($tags as $tag)
                            <div class="flex items-center gap-4 px-5 py-3.5">
                                <span class="h-3 w-3 rounded-full shrink-0"
                                      style="background-color: {{ $tag->color ?? '#71717a' }}"></span>
                                <div class="flex-1 min-w-0">
                                    <span class="text-sm font-medium text-zinc-900">{{ $tag->name }}</span>
                                </div>
                                <span class="inline-flex items-center rounded-md bg-zinc-100 px-2 py-0.5 text-xs font-medium text-zinc-500">
                                    {{ $tag->issues_count }} issue{{ $tag->issues_count !== 1 ? 's' : '' }}
                                </span>
                                <span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium border"
                                      style="background-color: {{ $tag->color ?? '#71717a' }}20; color: {{ $tag->color ?? '#71717a' }}; border-color: {{ $tag->color ?? '#71717a' }}40">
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
    </div>
</x-app-layout>

@push('scripts')
<script>
const colorPicker = document.getElementById('color');
const colorHex    = document.getElementById('color-hex');

if (colorPicker) {
    colorPicker.addEventListener('input', e => {
        colorHex.value = e.target.value;
        // sync the hidden name=color input
        colorPicker.name = 'color';
    });
}

function syncColor(value) {
    if (/^#[0-9A-Fa-f]{6}$/.test(value)) {
        colorPicker.value = value;
    }
    colorHex.name  = '';
    colorPicker.name = 'color';
}

// On submit, ensure color field name is set correctly
document.querySelector('form').addEventListener('submit', () => {
    colorHex.name = '';
    colorPicker.name = 'color';
});
</script>
@endpush
