<x-app-layout title="Salles" eyebrow="Référentiel" subtitle="Ajoutez, modifiez ou désactivez les salles de l'université.">
    <x-slot name="actions">
        <a href="{{ route('admin.salles.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Ajouter une salle</a>
    </x-slot>

    <form method="GET" class="mb-5 flex flex-wrap items-center gap-2">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ request('q') }}" placeholder="Rechercher une salle…" class="input w-64 pl-10">
        </div>
        <select name="batiment" class="input w-auto" onchange="this.form.submit()">
            <option value="">Tous les bâtiments</option>
            @foreach ($batiments as $b)<option value="{{ $b }}" @selected(request('batiment') === $b)>Bâtiment {{ $b }}</option>@endforeach
        </select>
        <button class="btn-secondary">Filtrer</button>
    </form>

    @if ($salles->isEmpty())
        <x-empty-state icon="building" title="Aucune salle" text="Aucune salle ne correspond à votre recherche." />
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Salle</th><th>Type</th><th>Capacité</th><th>Département</th><th>Équipements</th><th>État</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($salles as $salle)
                        <tr>
                            <td>
                                <span class="font-bold text-navy-800">{{ $salle->nom_complet }}</span>
                                <span class="block text-xs text-slate-400">{{ $salle->etage == 0 ? 'Rez-de-chaussée' : 'Étage '.$salle->etage }}@if($salle->accessible_pmr) · ♿ PMR @endif</span>
                            </td>
                            <td>{{ $salle->libelleType() }}</td>
                            <td class="font-semibold">{{ $salle->capacite }}</td>
                            <td>{!! $salle->departement ? '<span class="badge-blue">'.e($salle->departement->code).'</span>' : '<span class="text-slate-400">Commune</span>' !!}</td>
                            <td class="max-w-xs"><div class="flex flex-wrap gap-1">@foreach (array_slice($salle->equipements ?? [], 0, 3) as $e)<span class="badge-slate font-medium">{{ $e }}</span>@endforeach @if (count($salle->equipements ?? []) > 3)<span class="text-xs text-slate-400">+{{ count($salle->equipements) - 3 }}</span>@endif</div></td>
                            <td>
                                @if (! $salle->active)<span class="badge-slate">Désactivée</span>
                                @elseif ($salle->validation_requise)<span class="badge-amber">Sur validation</span>
                                @else<span class="badge-green">Active</span>@endif
                            </td>
                            <td class="whitespace-nowrap text-right">
                                <a href="{{ route('admin.salles.edit', $salle) }}" class="btn-ghost btn-sm"><x-icon name="pencil" class="h-4 w-4" /> Modifier</a>
                                <x-confirm-form :action="route('admin.salles.destroy', $salle)" method="DELETE"
                                    title="Supprimer la salle {{ $salle->nom_complet }} ?"
                                    message="Si la salle a un historique de réservations, elle sera simplement désactivée."
                                    confirm="Supprimer">
                                    <x-slot name="trigger"><x-icon name="trash" class="h-4 w-4" /></x-slot>
                                </x-confirm-form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-5">{{ $salles->links() }}</div>
    @endif
</x-app-layout>
