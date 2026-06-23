<x-guest-layout>
    <div class="mb-5 text-center">
        <h2 class="text-lg font-semibold text-zinc-100">Set up your profile</h2>
        <p class="text-sm text-zinc-500 mt-1">Tell your team a bit about yourself.</p>
    </div>

    <form method="POST" action="{{ route('onboarding.store') }}" class="space-y-5">
        @csrf

        {{-- Avatar preview + color picker --}}
        <div x-data="{ color: '{{ old('avatar_color', '#10b981') }}' }" class="flex flex-col items-center gap-3">
            <div :style="`background-color: ${color}22; color: ${color}`"
                 class="h-16 w-16 rounded-full flex items-center justify-center text-xl font-bold uppercase select-none ring-2 ring-zinc-700">
                {{ auth()->user()->initials() }}
            </div>
            <div class="flex items-center gap-3">
                <input x-model="color" id="avatar_color" name="avatar_color" type="color"
                       class="h-8 w-10 rounded border border-zinc-700 bg-zinc-800 cursor-pointer p-0.5">
                <label for="avatar_color" class="text-xs text-zinc-400 cursor-pointer">Choose your badge color</label>
            </div>
            @error('avatar_color')<p class="text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="department" class="block text-sm font-medium text-zinc-400 mb-1.5">Department</label>
            <select id="department" name="department"
                    class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                <option value="">— Select department —</option>
                @foreach (['Engineering', 'Product', 'Design', 'QA', 'Marketing', 'Sales', 'Operations', 'HR', 'Finance'] as $dept)
                    <option value="{{ $dept }}" {{ old('department') === $dept ? 'selected' : '' }}>{{ $dept }}</option>
                @endforeach
            </select>
            @error('department')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="job_title" class="block text-sm font-medium text-zinc-400 mb-1.5">Job title</label>
            <input id="job_title" name="job_title" type="text"
                   value="{{ old('job_title') }}"
                   placeholder="e.g. Senior Developer"
                   class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
            @error('job_title')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <button type="submit"
                class="w-full px-4 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
            Save and continue
        </button>
    </form>

    <div class="mt-4 text-center">
        <a href="{{ route('projects.index') }}" class="text-xs text-zinc-600 hover:text-zinc-400 transition-colors">
            Skip for now
        </a>
    </div>
</x-guest-layout>
