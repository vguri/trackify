@php
$map = [
    'open'        => ['dot' => 'bg-emerald-400', 'bg' => 'bg-emerald-500/10', 'text' => 'text-emerald-400', 'label' => 'OPEN'],
    'in_progress' => ['dot' => 'bg-blue-400',    'bg' => 'bg-blue-500/10',    'text' => 'text-blue-400',    'label' => 'In progress'],
    'closed'      => ['dot' => 'bg-slate-500',   'bg' => 'bg-slate-500/10',   'text' => 'text-slate-400',   'label' => 'CLOSED'],
];
$s = $map[$status] ?? $map['open'];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $s['bg'] }} {{ $s['text'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $s['dot'] }}"></span>{{ $s['label'] }}
</span>
