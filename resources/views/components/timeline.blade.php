{{--
    Planning journalier : une ligne par salle, des blocs positionnés sur l'axe des heures.
    Attend des salles chargées avec leurs réservations du jour (->reservations, ->user).
--}}
@props(['salles', 'date'])
@php
    $debutH = (int) explode(':', config('salleo.heure_ouverture'))[0];
    $finH = (int) explode(':', config('salleo.heure_fermeture'))[0];
    $total = ($finH - $debutH) * 60;
    $minutes = fn ($t) => ((int) substr($t, 0, 2)) * 60 + (int) substr($t, 3, 2) - $debutH * 60;
    $heures = range($debutH, $finH);
    $estAujourdhui = \Illuminate\Support\Carbon::parse($date)->isToday();
    $maintenant = now()->hour * 60 + now()->minute - $debutH * 60;
@endphp

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <div class="min-w-[820px]">
            {{-- En-tête des heures --}}
            <div class="flex border-b border-slate-100 bg-slate-50">
                <div class="w-44 shrink-0 px-4 py-2.5 text-xs font-semibold uppercase tracking-wide text-slate-500">Salle</div>
                <div class="relative h-9 flex-1">
                    @foreach ($heures as $i => $h)
                        <span class="absolute top-2.5 text-xs font-medium text-slate-400 {{ $h === $debutH ? 'translate-x-1' : ($h === $finH ? '-translate-x-full pr-1' : '-translate-x-1/2') }}"
                              style="left: {{ ($h - $debutH) * 60 / $total * 100 }}%">{{ $h }}h</span>
                    @endforeach
                </div>
            </div>

            @forelse ($salles as $salle)
                <div class="flex border-b border-slate-100 last:border-0">
                    <div class="w-44 shrink-0 px-4 py-3">
                        <p class="text-sm font-bold text-navy-800">{{ $salle->nom_complet }}</p>
                        <p class="text-xs text-slate-400">{{ $salle->capacite }} places · {{ $salle->libelleType() }}</p>
                    </div>
                    <div class="tl-grid relative h-16 flex-1"
                         style="background-size: {{ 60 / $total * 100 }}% 100%">
                        @if ($estAujourdhui && $maintenant > 0 && $maintenant < $total)
                            <span class="absolute inset-y-0 z-10 w-px bg-rose-500" style="left: {{ $maintenant / $total * 100 }}%"></span>
                        @endif
                        @foreach ($salle->reservations as $r)
                            @php
                                $g = max(0, $minutes($r->heure_debut));
                                $d = min($total, $minutes($r->heure_fin));
                                $titre = substr($r->heure_debut, 0, 5).' - '.substr($r->heure_fin, 0, 5)
                                    .' · '.($r->user->nom_classe ?: $r->user->name)
                                    .' · '.$r->libelleMotif().' · '.$r->libelleStatut();
                            @endphp
                            @if ($d > $g)
                                <div class="tl-block {{ $r->statut === 'en_attente' ? 'tl-attente' : 'tl-confirmee' }}"
                                     style="left: {{ $g / $total * 100 }}%; width: {{ ($d - $g) / $total * 100 }}%"
                                     title="{{ $titre }}">
                                    <span class="block truncate">{{ $r->user->nom_classe ?: $r->user->name }}</span>
                                    <span class="block truncate font-medium opacity-80">{{ substr($r->heure_debut, 0, 5) }}-{{ substr($r->heure_fin, 0, 5) }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @empty
                <p class="px-4 py-10 text-center text-sm text-slate-500">Aucune salle à afficher.</p>
            @endforelse
        </div>
    </div>

    <div class="flex flex-wrap items-center gap-x-5 gap-y-1 border-t border-slate-100 bg-slate-50 px-4 py-2.5 text-xs text-slate-500">
        <span class="inline-flex items-center gap-1.5"><span class="h-3 w-3 rounded bg-brand-600"></span>Confirmée</span>
        <span class="inline-flex items-center gap-1.5"><span class="tl-attente relative h-3 w-3 rounded"></span>En attente de validation</span>
        @if ($estAujourdhui)<span class="inline-flex items-center gap-1.5"><span class="h-3 w-px bg-rose-500"></span>Maintenant</span>@endif
    </div>
</div>
