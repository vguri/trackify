<section class="space-y-4" x-data="{ confirming: false }">
    <div>
        <h2 class="text-sm font-semibold text-zinc-100 mb-1">Delete account</h2>
        <p class="text-sm text-zinc-500">Once your account is deleted, all of its data will be permanently removed. This cannot be undone.</p>
    </div>

    <button type="button" @click="confirming = true"
            class="px-4 py-2 rounded-lg border border-red-800 text-red-400 hover:bg-red-900/30 text-sm font-medium transition-colors">
        Delete account
    </button>

    <div x-show="confirming" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4"
         @keydown.escape.window="confirming = false">
        <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" @click="confirming = false"></div>
        <div class="relative bg-zinc-900 rounded-xl shadow-2xl border border-zinc-700 w-full max-w-md p-6" @click.stop>
            <h3 class="text-base font-semibold text-zinc-100 mb-2">Delete your account?</h3>
            <p class="text-sm text-zinc-400 mb-5">All your projects, issues, and data will be permanently deleted. Please enter your password to confirm.</p>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="del_password" class="block text-sm font-medium text-zinc-400 mb-1.5">Password</label>
                    <input id="del_password" name="password" type="password" placeholder="Your password"
                           class="w-full rounded-lg border border-zinc-700 bg-zinc-800 px-3 py-2 text-sm text-zinc-100 placeholder-zinc-500 focus:border-red-500 focus:ring-2 focus:ring-red-500/20 focus:outline-none transition">
                    @if ($errors->userDeletion->has('password'))
                        <p class="mt-1.5 text-xs text-red-400">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="confirming = false"
                            class="px-4 py-2 rounded-lg border border-zinc-700 text-sm font-medium text-zinc-300 hover:bg-zinc-800 transition-colors">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-red-600 hover:bg-red-700 text-white text-sm font-semibold transition-colors">
                        Delete account
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>
