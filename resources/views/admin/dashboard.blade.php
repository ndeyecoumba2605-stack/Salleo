<x-app-layout title="Tableau de bord" eyebrow="Administration" subtitle="Vue d'ensemble de l'occupation des salles.">
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <x-stat-card label="Salles actives" :value="$salles->count()" icon="building" tone="blue" />
        <x-stat-card label="Réservations aujourd'hui" :value="$aujourdhui" icon="calendar" tone="cyan" />
        <x-stat-card label="Réservations à venir" :value="$aVenir" icon="clock" tone="green" />
        <x-stat-card label="Demandes à valider" :value="$enAttente" icon="inbox" tone="amber" :href="route('admin.demandes')" />
    </div>

    <div class="mt-10 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Planning</p>
            <h2 class="mt-1 text-xl font-extrabold tracking-tight">{{ ucfirst(\Illuminate\Support\Carbon::parse($date)->translatedFormat('l j F Y')) }}</h2>
        </div>

        <form method="GET" class="flex flex-wrap items-center gap-2">
            @php($d = \Illuminate\Support\Carbon::parse($date))
            <a href="{{ route('admin.dashboard', array_filter(['date' => $d->copy()->subDay()->toDateString(), 'batiment' => $batiment])) }}" class="btn-secondary p-2.5" aria-label="Jour précédent"><x-icon name="chevron-left" class="h-4 w-4" /></a>
            <input type="date" name="date" value="{{ $date }}" class="input w-auto" onchange="this.form.submit()">
            <a href="{{ route('admin.dashboard', array_filter(['date' => $d->copy()->addDay()->toDateString(), 'batiment' => $batiment])) }}" class="btn-secondary p-2.5" aria-label="Jour suivant"><x-icon name="chevron-right" class="h-4 w-4" /></a>
            <select name="batiment" class="input w-auto" onchange="this.form.submit()">
                <option value="">Tous les bâtiments</option>
                @foreach ($batiments as $b)<option value="{{ $b }}" @selected($batiment === $b)>Bâtiment {{ $b }}</option>@endforeach
            </select>
            @if (! $d->isToday())<a href="{{ route('admin.dashboard') }}" class="btn-ghost">Aujourd'hui</a>@endif
            <a href="{{ route('admin.planning.pdf', array_filter(['date' => $date, 'batiment' => $batiment])) }}" class="btn-secondary"><x-icon name="download" class="h-4 w-4" /> Exporter en PDF</a>
        </form>
    </div>

    <div class="mt-4"><x-timeline :salles="$salles" :date="$date" /></div>
</x-app-layout>
