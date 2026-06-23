@php
$map = [
    'low'    => ['dot' => 'bg-teal-400',   'bg' => 'bg-teal-500/10',   'text' => 'text-teal-400',   'label' => 'Low'],
    'medium' => ['dot' => 'bg-amber-400',  'bg' => 'bg-amber-500/10',  'text' => 'text-amber-400',  'label' => 'Medium'],
    'high'   => ['dot' => 'bg-rose-400',   'bg' => 'bg-rose-500/10',   'text' => 'text-rose-400',   'label' => 'High'],
];
$p = $map[$priority] ?? $map['medium'];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium {{ $p['bg'] }} {{ $p['text'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $p['dot'] }}"></span>{{ $p['label'] }}
</span>
