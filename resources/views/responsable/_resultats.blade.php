@php
    $jour = \Illuminate\Support\Carbon::parse($criteres['date'])->translatedFormat('l j F Y');
    $creneau = $criteres['heure_debut'].' – '.$criteres['heure_fin'];
    $estChef = auth()->user()->isChefDepartement();
@endphp

@if ($resultat['salles']->isEmpty())
    <x-empty-state icon="building" title="Aucune salle disponible sur ce créneau"
        :text="ucfirst($jour).' · '.$creneau.' · '.$criteres['effectif'].' personnes'">
        @if ($alt = $resultat['alternative'])
            <div class="mx-auto max-w-md rounded-2xl bg-brand-50 p-5 text-left ring-1 ring-brand-200">
                <p class="eyebrow">Suggestion alternative</p>
                <p class="mt-2 text-sm text-slate-700">
                    @if ($alt['type'] === 'autre_batiment')
                        La salle <strong>{{ $alt['salle']->nom_complet }}</strong> (autre bâtiment) est libre sur le même créneau.
                    @else
                        La salle <strong>{{ $alt['salle']->nom_complet }}</strong> est libre de <strong>{{ $alt['debut'] }} à {{ $alt['fin'] }}</strong>.
                    @endif
                </p>
                <div class="mt-4">
                    @include('responsable._reserver', ['salle' => $alt['salle'], 'debut' => $alt['debut'], 'fin' => $alt['fin']])
                </div>
            </div>
        @else
            <p class="text-sm text-slate-500">Essayez un autre jour, un autre créneau ou moins de critères.</p>
        @endif
    </x-empty-state>
@else
    <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
        <div>
            <h2 class="text-xl font-extrabold tracking-tight">{{ $resultat['salles']->count() }} salle{{ $resultat['salles']->count() > 1 ? 's' : '' }} disponible{{ $resultat['salles']->count() > 1 ? 's' : '' }}</h2>
            <p class="text-sm text-slate-500">{{ ucfirst($jour) }} · {{ $creneau }} · {{ $criteres['effectif'] }} personnes</p>
        </div>
    </div>

    <div class="space-y-3">
        @foreach ($resultat['salles'] as $salle)
            @php
                $reco = $resultat['recommandee']?->is($salle);
                $taux = min(100, round($criteres['effectif'] / $salle->capacite * 100));
                $validation = $salle->validation_requise && ! $estChef;
            @endphp
            <article class="card flex flex-col gap-5 p-5 sm:flex-row sm:items-center {{ $reco ? 'ring-2 ring-accent-500 shadow-pop' : '' }}">
                <span class="grid h-16 min-w-16 shrink-0 self-start place-items-center whitespace-nowrap rounded-2xl px-3 text-base font-extrabold {{ $reco ? 'bg-gradient-to-br from-brand-600 to-accent-500 text-white' : 'bg-slate-100 text-navy-800' }}">
                    {{ $salle->nom_complet }}
                </span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-bold">Salle {{ $salle->nom_complet }}</h3>
                        @if ($reco)<span class="badge-cyan"><x-icon name="star" class="h-3.5 w-3.5" /> Recommandée</span>@endif
                        @if ($validation)<span class="badge-amber">Sur validation</span>@endif
                        @if ($salle->accessible_pmr)<span class="badge-slate">♿ PMR</span>@endif
                    </div>
                    <p class="mt-0.5 text-sm text-slate-500">
                        {{ $salle->libelleType() }} · {{ $salle->etage == 0 ? 'Rez-de-chaussée' : 'Étage '.$salle->etage }}
                        @if ($salle->departement) · {{ $salle->departement->nom }}@endif
                    </p>

                    <div class="mt-3 flex items-center gap-3">
                        <div class="h-2 w-40 overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full {{ $taux > 90 ? 'bg-amber-400' : 'bg-accent-500' }}" style="width: {{ $taux }}%"></div>
                        </div>
                        <span class="text-xs font-medium text-slate-500">{{ $criteres['effectif'] }} / {{ $salle->capacite }} places · {{ $taux }} %</span>
                    </div>

                    @if ($salle->equipements)
                        <div class="mt-3 flex flex-wrap gap-1.5">
                            @foreach ($salle->equipements as $eq)<span class="badge-slate font-medium">{{ $eq }}</span>@endforeach
                        </div>
                    @endif
                </div>

                <div class="sm:text-right">
                    @include('responsable._reserver', ['salle' => $salle, 'debut' => $criteres['heure_debut'], 'fin' => $criteres['heure_fin']])
                </div>
            </article>
        @endforeach
    </div>
@endif
