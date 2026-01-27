@props(['label', 'value', 'hint' => null])

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
    <div class="text-xs font-semibold text-slate-500">{{ $label }}</div>
    <div class="mt-2 text-3xl font-semibold tracking-tight">{{ $value }}</div>
    @if($hint)
        <div class="mt-1 text-xs text-slate-500">{{ $hint }}</div>
    @endif
</div>
