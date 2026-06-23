<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . ' | Trackify' : 'Trackify' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-zinc-950 text-zinc-100 antialiased" style="font-family: 'Inter', sans-serif;">

    <nav class="fixed top-0 inset-x-0 z-40 bg-zinc-900 border-b border-zinc-800 h-14" x-data="{ mobileOpen: false }">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between">

            <a href="{{ route('projects.index') }}" class="flex items-center gap-2.5 font-semibold text-zinc-100 text-lg tracking-tight shrink-0">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500 text-white text-sm font-bold select-none">T</span>
                Trackify
            </a>

            {{-- Desktop nav links --}}
            <div class="hidden sm:flex items-center gap-1">
                <a href="{{ route('projects.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('projects.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    Projects
                </a>
                <a href="{{ route('tags.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('tags.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    Tags
                </a>
                <a href="{{ route('users.index') }}"
                   class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    Team
                </a>
            </div>

            <div class="flex items-center gap-2">
                {{-- Desktop user info + sign out --}}
                <a href="{{ route('profile.edit') }}"
                   class="hidden sm:flex items-center gap-2 px-2 py-1 rounded-lg hover:bg-zinc-800 transition-colors group">
                    @if (auth()->user()->avatarUrl())
                        <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}"
                             class="h-7 w-7 rounded-full object-cover ring-1 ring-zinc-700">
                    @else
                        <span class="h-7 w-7 rounded-full text-xs font-semibold flex items-center justify-center uppercase select-none"
                              style="background-color:{{ auth()->user()->avatar_color ?? '#10b981' }}20;color:{{ auth()->user()->avatar_color ?? '#10b981' }}">
                            {{ auth()->user()->initials() }}
                        </span>
                    @endif
                    <span class="text-sm text-zinc-400 font-medium group-hover:text-zinc-100 transition-colors">{{ auth()->user()->name }}</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                        class="px-3 py-1.5 rounded-md text-sm font-medium text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800 transition-colors">
                        Sign out
                    </button>
                </form>

                {{-- Mobile hamburger --}}
                <button @click="mobileOpen = !mobileOpen"
                        class="sm:hidden p-2 rounded-md text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800 transition-colors"
                        aria-label="Toggle menu">
                    <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                    </svg>
                    <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        {{-- Mobile menu --}}
        <div x-show="mobileOpen" x-cloak
             class="sm:hidden absolute top-14 inset-x-0 bg-zinc-900 border-b border-zinc-800 z-50 shadow-lg">
            <div class="max-w-screen-xl mx-auto px-4 py-3 space-y-1">
                <a href="{{ route('projects.index') }}"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('projects.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                    </svg>
                    Projects
                </a>
                <a href="{{ route('tags.index') }}"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('tags.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6h.008v.008H6V6z"/>
                    </svg>
                    Tags
                </a>
                <a href="{{ route('users.index') }}"
                   class="flex items-center gap-2 px-3 py-2.5 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('users.*') ? 'bg-zinc-800 text-zinc-100' : 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800' }}">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                    </svg>
                    Team
                </a>
                <div class="border-t border-zinc-800 pt-2 mt-2 flex items-center justify-between">
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 px-3 py-1 rounded-lg hover:bg-zinc-800 transition-colors">
                        @if (auth()->user()->avatarUrl())
                            <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}"
                                 class="h-7 w-7 rounded-full object-cover ring-1 ring-zinc-700">
                        @else
                            <span class="h-7 w-7 rounded-full text-xs font-semibold flex items-center justify-center uppercase select-none"
                                  style="background-color:{{ auth()->user()->avatar_color ?? '#10b981' }}20;color:{{ auth()->user()->avatar_color ?? '#10b981' }}">
                                {{ auth()->user()->initials() }}
                            </span>
                        @endif
                        <span class="text-sm text-zinc-300">{{ auth()->user()->name }}</span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-md text-sm font-medium text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800 transition-colors mr-1">
                            Sign out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <main class="pt-14 min-h-screen">
        <div class="max-w-screen-xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-lg bg-emerald-900/40 border border-emerald-700 px-4 py-3 text-sm text-emerald-300">
                    <svg class="h-4 w-4 shrink-0 text-emerald-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 flex items-center gap-3 rounded-lg bg-red-900/40 border border-red-700 px-4 py-3 text-sm text-red-300">
                    <svg class="h-4 w-4 shrink-0 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd"/>
                    </svg>
                    {{ session('error') }}
                </div>
            @endif

            {{ $slot }}
        </div>
    </main>

    @stack('scripts')
</body>
</html>
