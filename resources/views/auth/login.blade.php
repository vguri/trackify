<x-guest-layout>
    <h2 class="text-lg font-semibold text-zinc-100 mb-1">Welcome back</h2>
    <p class="text-sm text-zinc-500 mb-6">Sign in to your account</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-400 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('email') ? 'border-red-500' : 'border-zinc-700' }}">
            @error('email')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-zinc-400 mb-1.5">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full rounded-lg border bg-zinc-800 px-3 py-2 text-sm text-zinc-100 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 focus:outline-none transition {{ $errors->has('password') ? 'border-red-500' : 'border-zinc-700' }}">
            @error('password')<p class="mt-1.5 text-xs text-red-400">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-zinc-600 bg-zinc-800 text-emerald-500 focus:ring-emerald-500">
                <span class="text-sm text-zinc-400">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-emerald-400 hover:text-emerald-300 transition-colors">
                    Forgot password?
                </a>
            @endif
        </div>

        <button type="submit"
            class="w-full px-4 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
            Sign in
        </button>

        <p class="text-center text-sm text-zinc-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-emerald-400 hover:text-emerald-300 font-medium transition-colors">Sign up</a>
        </p>
    </form>
</x-guest-layout>
