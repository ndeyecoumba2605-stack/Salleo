<x-app-layout title="Mes réservations" eyebrow="Réservation"
    subtitle="Vos réservations à venir. L'annulation est possible jusqu'à {{ config('salleo.delai_annulation_heures') }} h avant le début.">
    <x-slot name="actions">
        <a href="{{ route('responsable.recherche') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Nouvelle réservation</a>
    </x-slot>

    @forelse ($reservations as $r)
        <article class="card mb-3 flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
            {{-- Bloc date --}}
            <div class="flex w-full shrink-0 items-center gap-3 sm:w-auto sm:flex-col sm:gap-0">
                <div class="w-16 overflow-hidden rounded-2xl text-center ring-1 ring-slate-200">
                    <div class="bg-brand-600 py-0.5 text-[10px] font-bold uppercase tracking-widest text-white">{{ $r->date->translatedFormat('M') }}</div>
                    <div class="py-1.5 text-2xl font-extrabold leading-none text-navy-800">{{ $r->date->format('d') }}</div>
                </div>
                <span class="text-xs font-semibold capitalize text-slate-400 sm:mt-1">{{ $r->date->translatedFormat('l') }}</span>
            </div>

            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-base font-bold">Salle {{ $r->salle->nom_complet }}</h3>
                    <x-badge-statut :reservation="$r" />
                </div>
                <p class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-slate-500">
                    <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4" />{{ substr($r->heure_debut, 0, 5) }} – {{ substr($r->heure_fin, 0, 5) }}</span>
                    <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" />{{ $r->effectif }} pers.</span>
                    <span>{{ $r->libelleMotif() }}</span>
                </p>
                @if ($r->statut === 'en_attente')
                    <p class="mt-2 text-xs text-amber-700">Cette demande attend la validation du responsable de la salle.</p>
                @endif
            </div>

            <div class="shrink-0">
                @if ($r->peutEtreAnnulee())
                    <x-confirm-form :action="route('responsable.reservations.annuler', $r)" method="DELETE"
                        title="Annuler cette réservation ?"
                        :message="'La salle '.$r->salle->nom_complet.' sera libérée le '.$r->date->format('d/m/Y').' de '.substr($r->heure_debut, 0, 5).' à '.substr($r->heure_fin, 0, 5).'.'"
                        confirm="Oui, annuler">
                        <x-slot name="trigger"><x-icon name="trash" class="h-4 w-4" /> Annuler</x-slot>
                    </x-confirm-form>
                @else
                    <span class="text-xs text-slate-400" title="Le délai d'annulation est dépassé">Annulation impossible</span>
                @endif
            </div>
        </article>
    @empty
        <x-empty-state icon="calendar" title="Aucune réservation à venir" text="Trouvez une salle libre et réservez-la en quelques clics.">
            <a href="{{ route('responsable.recherche') }}" class="btn-primary"><x-icon name="search" class="h-4 w-4" /> Rechercher une salle</a>
        </x-empty-state>
    @endforelse
</x-app-layout>
