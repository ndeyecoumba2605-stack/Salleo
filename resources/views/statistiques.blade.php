@php
    $max = fn ($c, $k = 'total') => max(1, (int) collect($c)->max($k));
    $statutsLib = ['confirmee' => 'Confirmées', 'honoree' => 'Honorées', 'en_attente' => 'En attente', 'annulee' => 'Annulées', 'refusee' => 'Refusées', 'expiree' => 'Expirées'];
    $statutsCol = ['confirmee' => 'bg-emerald-500', 'honoree' => 'bg-brand-600', 'en_attente' => 'bg-amber-400', 'annulee' => 'bg-slate-400', 'refusee' => 'bg-rose-500', 'expiree' => 'bg-slate-300'];
    $totalStatuts = max(1, $stats['parStatut']->sum());
@endphp
<x-app-layout title="Statistiques"
    :eyebrow="$departement ? 'Département '.$departement->nom : 'Administration'"
    subtitle="Indicateurs d'usage des salles sur la période choisie.">

    <form method="GET" action="{{ $action }}" class="mb-6 flex flex-wrap items-end gap-3">
        <div><label class="label" for="du">Du</label><input id="du" type="date" name="du" value="{{ $du }}" class="input"></div>
        <div><label class="label" for="au">Au</label><input id="au" type="date" name="au" value="{{ $au }}" class="input"></div>
        <button class="btn-primary">Afficher</button>
    </form>

    {{-- Indicateurs clés --}}
    <div class="grid gap-4 lg:grid-cols-4">
        <div class="card card-pad lg:col-span-2">
            <p class="text-sm font-medium text-slate-500">Taux d'occupation des salles</p>
            <p class="mt-1 text-5xl font-extrabold tracking-tight text-brand-600">{{ $stats['taux'] }}<span class="text-2xl text-slate-400"> %</span></p>
            <div class="mt-4 h-3 overflow-hidden rounded-full bg-slate-100">
                <div class="h-full rounded-full bg-gradient-to-r from-brand-600 to-accent-500" style="width: {{ min($stats['taux'], 100) }}%"></div>
            </div>
            <p class="mt-2 text-xs text-slate-400">Sur {{ $stats['nbSalles'] }} salle{{ $stats['nbSalles'] > 1 ? 's' : '' }} active{{ $stats['nbSalles'] > 1 ? 's' : '' }}, de {{ config('salleo.heure_ouverture') }} à {{ config('salleo.heure_fermeture') }}.</p>
        </div>
        <x-stat-card label="Réservations effectives" :value="$stats['totalReservations']" icon="calendar" tone="cyan" />
        <x-stat-card label="Heures réservées" :value="$stats['heuresReservees'].' h'" icon="clock" tone="green" />
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        @foreach ([
            ['Salles les plus demandées', $stats['topSalles'], fn ($s) => $s->nom_complet, fn ($s) => $s->total, 'bg-brand-600'],
            ['Classes les plus actives', $stats['topClasses'], fn ($c) => $c->classe, fn ($c) => $c->total, 'bg-accent-500'],
        ] as [$titre, $lignes, $nom, $val, $couleur])
            @php $m = max(1, (int) $lignes->map($val)->max()); @endphp
            <div class="card card-pad">
                <h3 class="font-bold">{{ $titre }}</h3>
                <div class="mt-4 space-y-3">
                    @forelse ($lignes as $l)
                        <div>
                            <div class="mb-1 flex justify-between text-sm"><span class="font-medium">{{ $nom($l) }}</span><span class="font-bold text-navy-800">{{ $val($l) }}</span></div>
                            <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full {{ $couleur }}" style="width: {{ $val($l) / $m * 100 }}%"></div></div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                    @endforelse
                </div>
            </div>
        @endforeach

        <div class="card card-pad">
            <h3 class="font-bold">Créneaux les plus chargés</h3>
            @php $m = $max($stats['topCreneaux']); @endphp
            <div class="mt-4 space-y-3">
                @forelse ($stats['topCreneaux'] as $c)
                    <div>
                        <div class="mb-1 flex justify-between text-sm"><span class="font-medium">À partir de {{ substr($c->heure_debut, 0, 5) }}</span><span class="font-bold text-navy-800">{{ $c->total }}</span></div>
                        <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-emerald-500" style="width: {{ $c->total / $m * 100 }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-pad">
            <h3 class="font-bold">Objet des réservations</h3>
            <div class="mt-4 space-y-3">
                @php $mm = max(1, (int) $stats['parMotif']->max()); @endphp
                @forelse ($stats['parMotif'] as $k => $n)
                    <div>
                        <div class="mb-1 flex justify-between text-sm"><span class="font-medium">{{ \App\Models\Reservation::MOTIFS[$k] ?? $k }}</span><span class="font-bold text-navy-800">{{ $n }}</span></div>
                        <div class="h-2 rounded-full bg-slate-100"><div class="h-2 rounded-full bg-amber-400" style="width: {{ $n / $mm * 100 }}%"></div></div>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Pas encore de données sur cette période.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Répartition des demandes par statut --}}
    <div class="card card-pad mt-6">
        <h3 class="font-bold">Devenir des demandes</h3>
        @if ($stats['parStatut']->isEmpty())
            <p class="mt-3 text-sm text-slate-400">Pas encore de données sur cette période.</p>
        @else
            <div class="mt-4 flex h-4 overflow-hidden rounded-full bg-slate-100">
                @foreach ($statutsLib as $k => $l)
                    @if ($n = $stats['parStatut'][$k] ?? 0)
                        <div class="{{ $statutsCol[$k] }}" style="width: {{ $n / $totalStatuts * 100 }}%" title="{{ $l }} : {{ $n }}"></div>
                    @endif
                @endforeach
            </div>
            <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm">
                @foreach ($statutsLib as $k => $l)
                    @if ($n = $stats['parStatut'][$k] ?? 0)
                        <span class="inline-flex items-center gap-2"><span class="h-3 w-3 rounded {{ $statutsCol[$k] }}"></span>{{ $l }} <strong class="text-navy-800">{{ $n }}</strong></span>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
</x-app-layout>
