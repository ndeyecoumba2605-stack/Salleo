@props(['reservation'])
@php
    $classe = match ($reservation->statut) {
        'confirmee' => 'badge-green',
        'en_attente' => 'badge-amber',
        'refusee' => 'badge-red',
        'annulee' => 'badge-slate',
        'honoree' => 'badge-blue',
        'expiree' => 'badge-slate',
        default => 'badge-slate',
    };
@endphp
<span {{ $attributes->merge(['class' => $classe]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current opacity-70"></span>{{ $reservation->libelleStatut() }}
</span>
