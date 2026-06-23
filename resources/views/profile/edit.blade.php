<x-app-layout>
    <x-slot name="title">My Profile</x-slot>

    <div class="max-w-3xl space-y-6">

        {{-- Header card --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <div class="flex items-start gap-5">
                {{-- Avatar --}}
                <div class="relative shrink-0 group">
                    @if ($user->avatarUrl())
                        <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                             class="h-20 w-20 rounded-2xl object-cover ring-2 ring-zinc-700">
                    @else
                        <div class="h-20 w-20 rounded-full text-2xl font-bold flex items-center justify-center uppercase select-none ring-2 ring-zinc-700"
                             style="background-color:{{ $user->avatar_color ?? '#10b981' }}22;color:{{ $user->avatar_color ?? '#10b981' }}">
                            {{ $user->initials() }}
                        </div>
                    @endif
                </div>

                {{-- Info --}}
                <div class="flex-1 min-w-0">
                    <h1 class="text-2xl font-bold text-zinc-100">{{ $user->name }}</h1>
                    @if ($user->job_title)
                        <p class="text-sm text-zinc-400 mt-0.5">{{ $user->job_title }}</p>
                    @endif
                    <div class="flex items-center gap-2 mt-2 flex-wrap">
                        @if ($user->department)
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium bg-zinc-800 text-zinc-400">
                                {{ $user->department }}
                            </span>
                        @endif
                        <span class="text-xs text-zinc-600">{{ $user->email }}</span>
                    </div>
                </div>
            </div>

            {{-- Stats --}}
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
                        {{ $user->assignedIssues()->where('status', 'closed')->count() }}
                    </p>
                    <p class="text-xs text-zinc-500 mt-0.5">Closed</p>
                </div>
            </div>
        </div>

        {{-- Edit profile --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <h2 class="text-sm font-semibold text-zinc-100 mb-5">Edit profile</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PATCH')

                {{-- Avatar upload --}}
                <div>
                    <label class="block text-sm font-medium text-zinc-400 mb-3">Profile photo</label>
                    <div class="flex items-center gap-4">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}"
                                 class="h-14 w-14 rounded-xl object-cover ring-1 ring-zinc-700">
                        @else
                            <div class="h-14 w-14 rounded-xl text-lg font-bold flex items-center justify-center uppercase select-none"
                                 style="background-color:{{ $user->avatar_color ?? '#10b981' }}20;color:{{ $user->avatar_color ?? '#10b981' }}">
                                {{ $user->initials() }}
                            </div>
                        @endif
                        <div class="flex flex-col gap-2">
                            <label for="avatar"
                                   class="cursor-pointer inline-flex items-center gap-2 px-3 py-1.5 rounded-lg border border-zinc-700 bg-zinc-800 text-xs font-medium text-zinc-300 hover:border-zinc-600 hover:text-zinc-100 transition-colors">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/>
                                </svg>
                                Upload photo
                            </label>
                            <input id="avatar" name="avatar" type="file" accept="image/*" class="sr-only"
                                   onchange="document.getElementById('avatar-filename').textContent = this.files[0]?.name ?? ''">
                            <span id="avatar-filename" class="text-xs text-zinc-600"></span>
                            @if ($user->avatarUrl())
                                <form method="POST" action="{{ route('profile.avatar.remove') }}" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-400 transition-colors">
                                        Remove photo
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                    @error('avatar')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    <p class="mt-2 text-xs text-zinc-600">JPG, PNG or GIF — max 2 MB. Leave empty to keep your current photo.</p>
                </div>

                <div class="border-t border-zinc-800 pt-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    {{-- Name --}}
                    <div class="sm:col-span-2">
                        <label for="name" class="block text-sm font-medium text-zinc-400 mb-1.5">Full name</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}"
                               required autocomplete="name"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('name')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div class="sm:col-span-2">
                        <label for="email" class="block text-sm font-medium text-zinc-400 mb-1.5">Email address</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}"
                               required autocomplete="email"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('email')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    {{-- Department --}}
                    <div>
                        <label for="department" class="block text-sm font-medium text-zinc-400 mb-1.5">Department</label>
                        <select id="department" name="department"
                                class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                            <option value="">— None —</option>
                            @foreach (['Engineering', 'Product', 'Design', 'QA', 'Marketing', 'Sales', 'Operations', 'HR', 'Finance'] as $dept)
                                <option value="{{ $dept }}" {{ old('department', $user->department) === $dept ? 'selected' : '' }}>
                                    {{ $dept }}
                                </option>
                            @endforeach
                        </select>
                        @error('department')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    {{-- Job title --}}
                    <div>
                        <label for="job_title" class="block text-sm font-medium text-zinc-400 mb-1.5">Job title</label>
                        <input id="job_title" name="job_title" type="text"
                               value="{{ old('job_title', $user->job_title) }}"
                               placeholder="e.g. Senior Developer"
                               class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-600 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                        @error('job_title')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>

                    {{-- Avatar color (used when no photo) --}}
                    <div>
                        <label for="avatar_color" class="block text-sm font-medium text-zinc-400 mb-1.5">
                            Avatar color
                            <span class="font-normal text-zinc-600 ml-1">— shown when no photo is set</span>
                        </label>
                        <div class="flex items-center gap-3">
                            <input id="avatar_color" name="avatar_color" type="color"
                                   value="{{ old('avatar_color', $user->avatar_color ?? '#10b981') }}"
                                   class="h-9 w-14 rounded-lg border border-zinc-700 bg-zinc-800 cursor-pointer p-0.5">
                            <span class="text-xs text-zinc-500">Pick a color for your initials badge</span>
                        </div>
                        @error('avatar_color')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-1">
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                        Save changes
                    </button>
                </div>
            </form>
        </div>

        {{-- Change password --}}
        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            <h2 class="text-sm font-semibold text-zinc-100 mb-5">Change password</h2>

            <form method="POST" action="{{ route('profile.password') }}" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-zinc-400 mb-1.5">Current password</label>
                    <input id="current_password" name="current_password" type="password" autocomplete="current-password"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                    @error('current_password')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-zinc-400 mb-1.5">New password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                    @error('password')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-zinc-400 mb-1.5">Confirm new password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition">
                </div>

                <div class="pt-1">
                    <button type="submit"
                            class="px-5 py-2 rounded-lg bg-zinc-700 hover:bg-zinc-600 text-zinc-100 text-sm font-semibold shadow-sm transition-colors">
                        Update password
                    </button>
                </div>
            </form>
        </div>

        {{-- Delete account --}}
        <div class="bg-zinc-900 rounded-xl border border-red-900/40 p-6">
            <h2 class="text-sm font-semibold text-zinc-100 mb-1">Delete account</h2>
            <p class="text-sm text-zinc-500 mb-5">Permanently delete your account and all your data. This cannot be undone.</p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('Are you sure? This will permanently delete your account.')">
                @csrf
                @method('DELETE')

                <div class="mb-4">
                    <label for="delete_password" class="block text-sm font-medium text-zinc-400 mb-1.5">
                        Confirm your password to continue
                    </label>
                    <input id="delete_password" name="password" type="password"
                           class="w-full max-w-xs rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 focus:outline-none transition">
                    @error('password', 'userDeletion')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <button type="submit"
                        class="px-5 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold shadow-sm transition-colors">
                    Delete account
                </button>
            </form>
        </div>

    </div>
</x-app-layout>
