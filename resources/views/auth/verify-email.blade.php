<x-guest-layout>
    <h2 class="text-lg font-semibold text-zinc-100 mb-1">Verify your email</h2>
    <p class="text-sm text-zinc-500 mb-5">Before getting started, please verify your email address by clicking the link we just emailed to you.</p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 p-3 rounded-lg bg-emerald-900/40 border border-emerald-700 text-sm text-emerald-300">
            A new verification link has been sent to your email address.
        </div>
    @endif

    <div class="flex items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-emerald-500 hover:bg-emerald-600 text-white text-sm font-semibold transition-colors">
                Resend email
            </button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm text-zinc-500 hover:text-zinc-300 transition-colors">
                Sign out
            </button>
        </form>
    </div>
</x-guest-layout>
