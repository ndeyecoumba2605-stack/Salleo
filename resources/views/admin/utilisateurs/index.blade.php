<x-app-layout title="Utilisateurs" eyebrow="Référentiel" subtitle="Comptes de la plateforme. C'est ici que vous créez les chefs de département.">
    <x-slot name="actions">
        <a href="{{ route('admin.utilisateurs.export', request()->query()) }}" class="btn-secondary"><x-icon name="download" class="h-4 w-4" /> Exporter Excel</a>
        <a href="{{ route('admin.utilisateurs.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Nouveau compte</a>
    </x-slot>

    <form method="GET" class="mb-5 flex flex-wrap items-center gap-2">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ request('q') }}" placeholder="Nom, e-mail, classe…" class="input w-64 pl-10">
        </div>
        <select name="role" class="input w-auto" onchange="this.form.submit()">
            <option value="">Tous les rôles</option>
            @foreach ($roles as $k => $l)<option value="{{ $k }}" @selected(request('role') === $k)>{{ $l }}</option>@endforeach
        </select>
        <select name="statut" class="input w-auto" onchange="this.form.submit()">
            <option value="">Tous les statuts</option>
            @foreach ($statuts as $k => $l)<option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>@endforeach
        </select>
        <button class="btn-secondary">Filtrer</button>
    </form>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="tbl">
                <thead><tr><th>Utilisateur</th><th>Rôle</th><th>Département</th><th>Classe</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                @foreach ($utilisateurs as $u)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-xs font-bold text-white">{{ $u->initiales() }}</span>
                                <div><p class="font-semibold text-navy-800">{{ $u->name }}</p><p class="text-xs text-slate-400">{{ $u->email }}</p></div>
                            </div>
                        </td>
                        <td><span class="{{ ['admin' => 'badge-slate', 'chef_departement' => 'badge-cyan', 'responsable' => 'badge-blue'][$u->role] ?? 'badge-slate' }}">{{ $u->libelleRole() }}</span></td>
                        <td>{{ $u->departement?->nom ?? '—' }}</td>
                        <td>{{ $u->nom_classe ?? '—' }}@if ($u->effectif)<span class="text-xs text-slate-400"> · {{ $u->effectif }}</span>@endif</td>
                        <td>
                            <span class="{{ ['approuve' => 'badge-green', 'en_attente' => 'badge-amber', 'refuse' => 'badge-red'][$u->statut_compte] ?? 'badge-slate' }}">{{ $u->libelleStatut() }}</span>
                            @unless ($u->hasVerifiedEmail())<span class="badge-slate mt-1">E-mail non vérifié</span>@endunless
                        </td>
                        <td class="whitespace-nowrap text-right">
                            <a href="{{ route('admin.utilisateurs.edit', $u) }}" class="btn-ghost btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Modifier</a>
                            @unless ($u->is(auth()->user()))
                                <x-confirm-form :action="route('admin.utilisateurs.destroy', $u)" method="DELETE"
                                    title="Supprimer le compte de {{ $u->name }} ?" message="Ses réservations seront également supprimées. Cette action est définitive." confirm="Supprimer">
                                    <x-slot name="trigger"><x-icon name="trash" class="h-4 w-4" /></x-slot>
                                </x-confirm-form>
                            @endunless
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-5">{{ $utilisateurs->links() }}</div>
</x-app-layout>
