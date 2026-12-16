@props(['light' => false, 'size' => 'md'])
@php
    $box = $size === 'lg' ? 'h-12 w-12 rounded-2xl' : 'h-9 w-9 rounded-xl';
    $text = $size === 'lg' ? 'text-3xl' : 'text-xl';
@endphp
<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}>
    <span class="{{ $box }} grid place-items-center bg-gradient-to-br from-brand-500 to-accent-500 text-white shadow-md shadow-brand-900/20">
        <x-icon name="door" class="h-5 w-5" />
    </span>
    <span class="{{ $text }} font-extrabold tracking-tight {{ $light ? 'text-white' : 'text-navy-800' }}">SALLEO</span>
</span>
