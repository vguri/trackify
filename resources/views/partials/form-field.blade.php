@props(['label', 'name', 'type' => 'text', 'required' => false, 'help' => null])

<div>
    <label for="{{ $name }}" class="block text-sm font-medium text-zinc-700 mb-1.5">
        {{ $label }}
        @if ($required) <span class="text-red-500">*</span> @endif
    </label>

    {{ $slot }}

    @error($name)
        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
    @enderror

    @if ($help)
        <p class="mt-1.5 text-xs text-zinc-400">{{ $help }}</p>
    @endif
</div>
