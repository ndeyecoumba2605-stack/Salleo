<x-app-layout title="Historique" eyebrow="Réservation" subtitle="Toutes vos réservations passées et à venir, avec leur statut.">
    @php
        $filtres = ['' => 'Toutes', 'honoree' => 'Honorées', 'annulee' => 'Annulées', 'refusee' => 'Refusées', 'expiree' => 'Expirées', 'confirmee' => 'À venir'];
    @endphp

    <div class="mb-5 flex flex-wrap gap-2">
        @foreach ($filtres as $k => $l)
            <a href="{{ route('responsable.historique', $k ? ['statut' => $k] : []) }}"
               class="rounded-full border px-4 py-1.5 text-sm font-semibold transition {{ (request('statut', '') === $k) ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-brand-300' }}">{{ $l }}</a>
        @endforeach
    </div>

    @if ($reservations->isEmpty())
        <x-empty-state icon="archive" title="Rien à afficher" text="Aucune réservation ne correspond à ce filtre." />
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead><tr><th>Date</th><th>Horaire</th><th>Salle</th><th>Objet</th><th>Statut</th></tr></thead>
                    <tbody>
                    @foreach ($reservations as $r)
                        <tr>
                            <td class="whitespace-nowrap font-semibold text-navy-800">{{ $r->date->format('d/m/Y') }}</td>
                            <td class="whitespace-nowrap">{{ substr($r->heure_debut, 0, 5) }} – {{ substr($r->heure_fin, 0, 5) }}</td>
                            <td>{{ $r->salle->nom_complet }}</td>
                            <td class="text-slate-500">{{ $r->libelleMotif() }}</td>
                            <td>
                                <x-badge-statut :reservation="$r" />
                                @if ($r->statut === 'refusee' && $r->motif_refus)
                                    <p class="mt-1 max-w-xs text-xs text-slate-500">« {{ $r->motif_refus }} »</p>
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
