@php
    $map = [
        'low'    => 'bg-zinc-100 text-zinc-500 ring-zinc-200',
        'medium' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'high'   => 'bg-red-50 text-red-700 ring-red-200',
    ];
    $icons = [
        'low'    => '↓',
        'medium' => '→',
        'high'   => '↑',
    ];
    $classes = $map[$priority] ?? 'bg-zinc-100 text-zinc-600 ring-zinc-200';
    $icon    = $icons[$priority] ?? '';
@endphp
<span class="inline-flex items-center gap-0.5 rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    <span>{{ $icon }}</span>
    {{ ucfirst($priority) }}
</span>
