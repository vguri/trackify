<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Trackify') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:300,400,500,600,700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full bg-zinc-950 antialiased" style="font-family: 'Inter', sans-serif;">
    <div class="min-h-screen flex flex-col items-center justify-center px-4">

        <div class="mb-8 text-center">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 font-semibold text-zinc-100 text-xl">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-500 text-white text-sm font-bold">T</span>
                Trackify
            </a>
        </div>

        <div class="w-full max-w-sm bg-zinc-900 rounded-xl border border-zinc-800 shadow-2xl px-6 py-7">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
