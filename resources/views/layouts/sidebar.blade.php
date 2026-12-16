@php
    $u = Auth::user();
    $aValider = ($u->isAdmin() || $u->isChefDepartement())
        ? \App\Models\Reservation::aValiderPar($u)->count() : 0;
    $inscriptions = ($u->isAdmin() || $u->isChefDepartement())
        ? \App\Models\User::inscriptionsAValiderPar($u)->count() : 0;

    // [libellé, route, motif d'activation, icône, pastille]
    $groupes = [];
    if ($u->isAdmin()) {
        $groupes = [
            'Supervision' => [
                ['Tableau de bord', 'admin.dashboard', 'admin.dashboard', 'grid', null],
                ['Demandes', 'admin.demandes', 'admin.demandes*', 'inbox', $aValider],
                ['Inscriptions', 'admin.inscriptions', 'admin.inscriptions*', 'users', $inscriptions],
                ['Réservations', 'admin.reservations.index', 'admin.reservations.*', 'list', null],
                ['Statistiques', 'admin.statistiques', 'admin.statistiques', 'chart', null],
            ],
            'Référentiel' => [
                ['Salles', 'admin.salles.index', 'admin.salles.*', 'building', null],
                ['Départements', 'admin.departements.index', 'admin.departements.*', 'academic', null],
                ['Utilisateurs', 'admin.utilisateurs.index', 'admin.utilisateurs.*', 'users', null],
            ],
        ];
    } elseif ($u->isChefDepartement()) {
        $groupes = [
            'Mon département' => [
                ['Tableau de bord', 'chef.dashboard', 'chef.dashboard', 'grid', null],
                ['Demandes à valider', 'chef.demandes', 'chef.demandes*', 'inbox', $aValider],
                ['Inscriptions', 'chef.inscriptions', 'chef.inscriptions*', 'users', $inscriptions],
                ['Réservations', 'chef.reservations.index', 'chef.reservations.*', 'list', null],
                ['Mes classes', 'chef.classes', 'chef.classes', 'users', null],
                ['Statistiques', 'chef.statistiques', 'chef.statistiques', 'chart', null],
            ],
            'Mes salles' => [
                ['Rechercher une salle', 'responsable.recherche', 'responsable.recherche', 'search', null],
                ['Mes réservations', 'responsable.reservations.index', 'responsable.reservations.*', 'calendar', null],
                ['Historique', 'responsable.historique', 'responsable.historique', 'archive', null],
            ],
        ];
    } else {
        $groupes = [
            'Réservation' => [
                ['Rechercher une salle', 'responsable.recherche', 'responsable.recherche', 'search', null],
                ['Mes réservations', 'responsable.reservations.index', 'responsable.reservations.*', 'calendar', null],
                ['Historique', 'responsable.historique', 'responsable.historique', 'archive', null],
            ],
        ];
    }
@endphp

<div class="flex h-full flex-col bg-gradient-to-b from-navy-800 via-navy-900 to-navy-950 text-white">
    <a href="{{ route('dashboard') }}" class="px-5 pb-2 pt-6"><x-logo light /></a>

    <nav class="flex-1 overflow-y-auto px-3 pb-4" aria-label="Navigation principale">
        @foreach ($groupes as $titre => $liens)
            <p class="nav-group">{{ $titre }}</p>
            <div class="space-y-1">
                @foreach ($liens as [$libelle, $route, $actif, $icone, $pastille])
                    <a href="{{ route($route) }}" class="nav-item {{ request()->routeIs($actif) ? 'nav-item-active' : '' }}"
                       @if (request()->routeIs($actif)) aria-current="page" @endif>
                        <x-icon :name="$icone" class="h-5 w-5 shrink-0" />
                        <span class="flex-1">{{ $libelle }}</span>
                        @if ($pastille)
                            <span class="grid h-5 min-w-5 place-items-center rounded-full bg-amber-400 px-1.5 text-[11px] font-bold text-navy-900">{{ $pastille }}</span>
                        @endif
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="border-t border-white/10 p-3">
        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-xl p-2 transition hover:bg-white/10">
            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-sm font-bold">{{ $u->initiales() }}</span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold">{{ $u->name }}</span>
                <span class="block truncate text-xs text-blue-200/70">{{ $u->libelleRole() }}@if($u->departement) · {{ $u->departement->code }}@endif</span>
            </span>
        </a>
        <form method="POST" action="{{ route('logout') }}" class="mt-1">
            @csrf
            <button class="nav-item w-full"><x-icon name="logout" class="h-5 w-5" />Se déconnecter</button>
        </form>
    </div>
</div>
