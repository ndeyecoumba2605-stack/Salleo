@props(['label', 'value', 'icon' => 'chart', 'tone' => 'blue', 'href' => null, 'hint' => null])
@php
    $tones = [
        'blue' => 'bg-brand-50 text-brand-600',
        'cyan' => 'bg-accent-50 text-accent-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'green' => 'bg-emerald-50 text-emerald-600',
        'red' => 'bg-rose-50 text-rose-600',
    ];
    $tag = $href ? 'a' : 'div';
@endphp
<{{ $tag }} @if($href) href="{{ $href }}" @endif
    class="card group flex items-center gap-4 p-5 {{ $href ? 'transition hover:-translate-y-0.5 hover:shadow-pop' : '' }}">
    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl {{ $tones[$tone] ?? $tones['blue'] }}">
        <x-icon :name="$icon" class="h-6 w-6" />
    </span>
    <span class="min-w-0">
        <span class="block text-2xl font-extrabold leading-none tracking-tight text-navy-800">{{ $value }}</span>
        <span class="mt-1.5 block text-sm leading-snug text-slate-500">{{ $label }}</span>
        @if ($hint)<span class="block text-xs text-slate-400">{{ $hint }}</span>@endif
    </span>
</{{ $tag }}>
