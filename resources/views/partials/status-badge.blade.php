@php
    $map = [
        'open'        => 'bg-sky-50 text-sky-700 ring-sky-200',
        'in_progress' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'closed'      => 'bg-zinc-100 text-zinc-500 ring-zinc-200',
    ];
    $labels = [
        'open'        => 'Open',
        'in_progress' => 'In progress',
        'closed'      => 'Closed',
    ];
    $classes = $map[$status] ?? 'bg-zinc-100 text-zinc-600 ring-zinc-200';
    $label   = $labels[$status] ?? $status;
@endphp
<span class="inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset {{ $classes }}">
    {{ $label }}
</span>
