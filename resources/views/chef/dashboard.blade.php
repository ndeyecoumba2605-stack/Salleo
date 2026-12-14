<x-app-layout :title="'Département '.$departement->nom" eyebrow="Chef de département"
    subtitle="Occupation de vos salles, demandes à valider et activité de vos classes.">
    <x-slot name="actions">
        <a href="{{ route('responsable.recherche') }}" class="btn-primary"><x-icon name="search" class="h-4 w-4" /> Réserver une salle</a>
    </x-slot>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Demandes à valider" :value="$aValider" icon="inbox" tone="amber" :href="route('chef.demandes')" />
        <x-stat-card label="Réservations à venir" :value="$aVenir" icon="calendar" tone="cyan" :href="route('chef.reservations.index')" />
        <x-stat-card label="Classes du département" :value="$nbClasses" icon="users" tone="blue" :href="route('chef.classes')" />
        <x-stat-card label="Occupation (30 jours)" :value="$taux.' %'" icon="chart" tone="green" :href="route('chef.statistiques')" />
    </div>

    <div class="mt-10 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Planning de mes salles</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight">{{ ucfirst(\Illuminate\Support\Carbon::parse($date)->translatedFormat('l j F Y')) }}</h2>
        </div>
        <form method="GET" class="flex items-center gap-2">
            @php($d = \Illuminate\Support\Carbon::parse($date))
            <a href="{{ route('chef.dashboard', ['date' => $d->copy()->subDay()->toDateString()]) }}" class="btn-secondary p-2.5" aria-label="Jour précédent"><x-icon name="chevron-left" class="h-4 w-4" /></a>
            <input type="date" name="date" value="{{ $date }}" class="input w-auto" onchange="this.form.submit()">
            <a href="{{ route('chef.dashboard', ['date' => $d->copy()->addDay()->toDateString()]) }}" class="btn-secondary p-2.5" aria-label="Jour suivant"><x-icon name="chevron-right" class="h-4 w-4" /></a>
        </form>
    </div>

    <div class="mt-4">
        @if ($salles->isEmpty())
            <x-empty-state icon="building" title="Aucune salle rattachée" text="L'administration n'a pas encore rattaché de salle à votre département." />
        @else
            <x-timeline :salles="$salles" :date="$date" />
        @endif
    </div>

    <div class="mt-10">
        <p class="eyebrow">À venir</p>
        <h2 class="mt-1 text-xl font-extrabold tracking-tight">Prochaines réservations du département</h2>
        <div class="card mt-4 divide-y divide-slate-100">
            @forelse ($prochaines as $r)
                <div class="flex flex-wrap items-center gap-x-6 gap-y-1 px-5 py-3.5">
                    <span class="w-24 text-sm font-bold text-navy-800">{{ $r->date->translatedFormat('D j M') }}</span>
                    <span class="w-28 text-sm text-slate-500">{{ substr($r->heure_debut, 0, 5) }} – {{ substr($r->heure_fin, 0, 5) }}</span>
                    <span class="flex-1 text-sm"><strong>{{ $r->salle->nom_complet }}</strong> · {{ $r->user->nom_classe ?: $r->user->name }}</span>
                    <x-badge-statut :reservation="$r" />
                </div>
            @empty
                <p class="px-5 py-8 text-center text-sm text-slate-500">Aucune réservation à venir.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
