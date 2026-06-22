<x-guest-layout>
    <h2 class="text-lg font-semibold text-zinc-900 mb-1">Welcome back</h2>
    <p class="text-sm text-zinc-500 mb-6">Sign in to your account</p>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autofocus autocomplete="username"
                   class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('email') ? 'border-red-400' : 'border-zinc-300' }}">
            @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-zinc-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="current-password"
                   class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('password') ? 'border-red-400' : 'border-zinc-300' }}">
            @error('password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center justify-between">
            <label class="flex items-center gap-2 cursor-pointer">
                <input id="remember_me" type="checkbox" name="remember"
                       class="h-4 w-4 rounded border-zinc-300 text-emerald-500 focus:ring-emerald-400">
                <span class="text-sm text-zinc-600">Remember me</span>
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sm text-emerald-600 hover:text-emerald-700 transition-colors">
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
            <a href="{{ route('register') }}" class="text-emerald-600 hover:text-emerald-700 font-medium transition-colors">Sign up</a>
        </p>
    </form>
</x-guest-layout>
