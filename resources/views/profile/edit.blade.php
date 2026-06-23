<x-app-layout>
    <x-slot name="title">Profile</x-slot>

    <div class="max-w-2xl space-y-6">
        <div>
            <h1 class="text-2xl font-bold text-zinc-100">Profile</h1>
            <p class="mt-1 text-sm text-zinc-500">Manage your account settings.</p>
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="bg-zinc-900 rounded-xl border border-zinc-800 p-6">
            @include('profile.partials.update-password-form')
        </div>

        <div class="bg-zinc-900 rounded-xl border border-red-900/50 p-6">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-app-layout>
