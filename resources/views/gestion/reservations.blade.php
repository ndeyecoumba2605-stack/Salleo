<x-app-layout title="Réservations" :eyebrow="$prefixe === 'admin' ? 'Administration' : 'Chef de département'"
    :subtitle="$prefixe === 'admin' ? 'Toutes les réservations de l\'université.' : 'Réservations de vos classes et sur les salles de votre département.'">
    <x-slot name="actions">
        <a href="{{ route($prefixe.'.reservations.export', request()->query()) }}" class="btn-secondary"><x-icon name="download" class="h-4 w-4" /> Exporter en CSV</a>
    </x-slot>

    <form method="GET" class="card card-pad mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-6">
        <div class="lg:col-span-2">
            <label class="label" for="q">Classe ou responsable</label>
            <input id="q" name="q" value="{{ request('q') }}" class="input" placeholder="Rechercher…">
        </div>
        <div>
            <label class="label" for="statut">Statut</label>
            <select id="statut" name="statut" class="input">
                <option value="">Tous</option>
                @foreach (['en_attente' => 'En attente', 'confirmee' => 'Confirmée', 'honoree' => 'Honorée', 'annulee' => 'Annulée', 'refusee' => 'Refusée', 'expiree' => 'Expirée'] as $k => $l)
                    <option value="{{ $k }}" @selected(request('statut') === $k)>{{ $l }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="label" for="salle">Salle</label>
            <select id="salle" name="salle" class="input">
                <option value="">Toutes</option>
                @foreach ($salles as $s)<option value="{{ $s->id }}" @selected(request('salle') == $s->id)>{{ $s->nom_complet }}</option>@endforeach
            </select>
        </div>
        <div><label class="label" for="du">Du</label><input id="du" type="date" name="du" value="{{ request('du') }}" class="input"></div>
        <div><label class="label" for="au">Au</label><input id="au" type="date" name="au" value="{{ request('au') }}" class="input"></div>
        <div class="flex items-center gap-2 sm:col-span-2 lg:col-span-6">
            <button class="btn-primary"><x-icon name="filter" class="h-4 w-4" /> Filtrer</button>
            @if (request()->hasAny(['q', 'statut', 'salle', 'du', 'au']))
                <a href="{{ route($prefixe.'.reservations.index') }}" class="btn-ghost">Réinitialiser</a>
            @endif
        </div>
    </form>

    @if ($reservations->isEmpty())
        <x-empty-state icon="list" title="Aucune réservation" text="Aucun résultat avec ces filtres." />
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Date</th><th>Horaire</th><th>Salle</th><th>Classe</th><th>Objet</th><th>Statut</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($reservations as $r)
                        <tr>
                            <td class="whitespace-nowrap font-semibold text-navy-800">{{ $r->date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap">{{ substr($r->heure_debut, 0, 5) }} – {{ substr($r->heure_fin, 0, 5) }}</td>
                            <td class="font-semibold">{{ $r->salle->nom_complet }}</td>
                            <td>{{ $r->user->nom_classe ?: $r->user->name }}<span class="block text-xs text-slate-400">{{ $r->effectif }} pers.</span></td>
                            <td class="text-slate-500">{{ $r->libelleMotif() }}</td>
                            <td><x-badge-statut :reservation="$r" /></td>
                            <td class="text-right">
                                @if (in_array($r->statut, \App\Models\Reservation::STATUTS_BLOQUANTS) && $r->date->gte(today()))
                                    <x-confirm-form :action="route($prefixe.'.reservations.annuler', $r)" method="DELETE"
                                        title="Annuler cette réservation ?"
                                        :message="'Le créneau sera libéré et '.$r->user->name.' sera prévenu par e-mail.'"
                                        confirm="Annuler la réservation">
                                        <x-slot name="trigger">Annuler</x-slot>
                                    </x-confirm-form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-5">{{ $reservations->links() }}</div>
    @endif
</x-app-layout>
