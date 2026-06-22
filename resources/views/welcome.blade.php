<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trackify — Project Issue Tracker</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="h-full bg-white antialiased" style="font-family: 'Inter', sans-serif;">

    <nav class="fixed top-0 inset-x-0 z-40 bg-white/80 backdrop-blur border-b border-zinc-100 h-14">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-full flex items-center justify-between">
            <div class="flex items-center gap-2.5 font-semibold text-zinc-900 text-lg">
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-500 text-white text-sm font-bold">T</span>
                Trackify
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-medium text-zinc-600 hover:text-zinc-900 transition-colors">Sign in</a>
                <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-medium transition-colors">Get started</a>
            </div>
        </div>
    </nav>

    <section class="pt-32 pb-20 px-4">
        <div class="max-w-3xl mx-auto text-center">
            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-700 mb-6">
                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                Built for small teams
            </span>
            <h1 class="text-5xl sm:text-6xl font-bold text-zinc-900 tracking-tight leading-tight mb-6">
                Track issues.<br>
                <span class="text-emerald-500">Ship faster.</span>
            </h1>
            <p class="text-lg text-zinc-500 max-w-xl mx-auto mb-10 leading-relaxed">
                Trackify keeps your team focused. Manage projects, report bugs, assign issues, and ship — all from one clean interface.
            </p>
            <div class="flex items-center justify-center gap-4">
                <a href="{{ route('register') }}" class="px-6 py-3 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
                    Start for free
                </a>
                <a href="{{ route('login') }}" class="px-6 py-3 rounded-lg border border-zinc-200 hover:border-zinc-300 text-zinc-700 text-sm font-semibold transition-colors">
                    Sign in
                </a>
            </div>
        </div>
    </section>

    <section class="py-16 px-4 bg-zinc-50 border-t border-zinc-100">
        <div class="max-w-5xl mx-auto grid sm:grid-cols-3 gap-8">
            <div class="bg-white rounded-xl p-6 border border-zinc-200 shadow-sm">
                <div class="h-9 w-9 rounded-lg bg-emerald-50 flex items-center justify-center mb-4">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 mb-2">Projects</h3>
                <p class="text-sm text-zinc-500 leading-relaxed">Organise work into projects with deadlines, descriptions, and full issue tracking.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-zinc-200 shadow-sm">
                <div class="h-9 w-9 rounded-lg bg-emerald-50 flex items-center justify-center mb-4">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 mb-2">Issues &amp; Tags</h3>
                <p class="text-sm text-zinc-500 leading-relaxed">Create issues with status, priority, and due dates. Tag them for quick filtering.</p>
            </div>
            <div class="bg-white rounded-xl p-6 border border-zinc-200 shadow-sm">
                <div class="h-9 w-9 rounded-lg bg-emerald-50 flex items-center justify-center mb-4">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z"/>
                    </svg>
                </div>
                <h3 class="font-semibold text-zinc-900 mb-2">Team collaboration</h3>
                <p class="text-sm text-zinc-500 leading-relaxed">Assign issues to team members and leave comments to keep everyone aligned.</p>
            </div>
        </div>
    </section>

    <footer class="py-8 px-4 text-center text-xs text-zinc-400 border-t border-zinc-100">
        &copy; {{ date('Y') }} Trackify. All rights reserved.
    </footer>

</body>
</html>
