@props(['variant' => 'default'])

@php
    $map = [
        'default' => 'bg-slate-100 text-slate-700 border-slate-200',
        'ok'      => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'low'     => 'bg-amber-50 text-amber-700 border-amber-200',
        'out'     => 'bg-rose-50 text-rose-700 border-rose-200',
    ];
    $classes = 'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border ' . ($map[$variant] ?? $map['default']);
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</span>
