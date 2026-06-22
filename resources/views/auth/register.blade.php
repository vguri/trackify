<x-guest-layout>
    <h2 class="text-lg font-semibold text-zinc-900 mb-1">Create an account</h2>
    <p class="text-sm text-zinc-500 mb-6">Start tracking your projects today</p>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-zinc-700 mb-1.5">Name</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}"
                   required autofocus autocomplete="name"
                   class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('name') ? 'border-red-400' : 'border-zinc-300' }}">
            @error('name')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-zinc-700 mb-1.5">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   required autocomplete="username"
                   class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm placeholder-zinc-400 focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('email') ? 'border-red-400' : 'border-zinc-300' }}">
            @error('email')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-zinc-700 mb-1.5">Password</label>
            <input id="password" type="password" name="password"
                   required autocomplete="new-password"
                   class="w-full rounded-lg border bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition {{ $errors->has('password') ? 'border-red-400' : 'border-zinc-300' }}">
            @error('password')<p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-zinc-700 mb-1.5">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   required autocomplete="new-password"
                   class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-2 text-sm text-zinc-900 shadow-sm focus:border-emerald-400 focus:ring-2 focus:ring-emerald-100 focus:outline-none transition">
        </div>

        <button type="submit"
            class="w-full px-4 py-2.5 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold shadow-sm transition-colors">
            Create account
        </button>

        <p class="text-center text-sm text-zinc-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-emerald-600 hover:text-emerald-700 font-medium transition-colors">Sign in</a>
        </p>
    </form>
</x-guest-layout>
