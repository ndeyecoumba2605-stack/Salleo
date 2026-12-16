<x-app-layout title="Demandes à valider" :eyebrow="$prefixe === 'admin' ? 'Administration' : 'Chef de département'"
    :subtitle="$prefixe === 'admin' ? 'Toutes les demandes qui attendent une validation.' : 'Demandes portant sur les salles de votre département.'">

    @forelse ($demandes as $d)
        @php $depassee = $d->effectif > $d->salle->capacite; @endphp
        <article class="card mb-3 p-5" x-data="{ refus: false }">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center">
                <span class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-amber-50 text-sm font-extrabold text-amber-700">{{ $d->salle->nom_complet }}</span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-bold">{{ $d->user->nom_classe ?: $d->user->name }}</h3>
                        <span class="badge-slate">{{ $d->libelleMotif() }}</span>
                        @if ($d->user->departement)<span class="badge-blue">{{ $d->user->departement->code }}</span>@endif
                    </div>
                    <p class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
                        <span class="inline-flex items-center gap-1.5"><x-icon name="calendar" class="h-4 w-4" />{{ $d->date->translatedFormat('l j F Y') }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" />{{ substr($d->heure_debut, 0, 5) }} – {{ substr($d->heure_fin, 0, 5) }}</span>
                        <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" />{{ $d->effectif }} / {{ $d->salle->capacite }} places</span>
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Demandé par {{ $d->user->name }} · {{ $d->created_at->diffForHumans() }}</p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <form method="POST" action="{{ route($prefixe.'.demandes.approuver', $d) }}">
                        @csrf
                        <button class="btn-success"><x-icon name="check" class="h-4 w-4" /> Approuver</button>
                    </form>
                    <button type="button" @click="refus = !refus" class="btn-secondary text-rose-600"><x-icon name="x-circle" class="h-4 w-4" /> Refuser</button>
                </div>
            </div>

            {{-- Refus avec motif --}}
            <form x-show="refus" x-cloak x-transition method="POST" action="{{ route($prefixe.'.demandes.refuser', $d) }}"
                  class="mt-4 flex flex-col gap-3 rounded-2xl bg-rose-50/60 p-4 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="label" for="motif-{{ $d->id }}">Motif du refus (transmis au responsable)</label>
                    <input id="motif-{{ $d->id }}" name="motif_refus" maxlength="300" class="input" placeholder="Ex. : salle réservée pour une soutenance ce jour-là">
                </div>
                <button class="btn-danger">Confirmer le refus</button>
            </form>
        </article>
    @empty
        <x-empty-state icon="check" title="Tout est à jour" text="Aucune demande n'attend de validation pour le moment." />
    @endforelse
</x-app-layout>
