<x-app-layout title="Inscriptions à approuver" :eyebrow="$prefixe === 'admin' ? 'Administration' : 'Chef de département'"
    :subtitle="$prefixe === 'admin'
        ? 'Chefs de département qui demandent un compte (e-mail déjà vérifié).'
        : 'Responsables de classe de votre département qui demandent un compte (e-mail déjà vérifié).'">

    @forelse ($inscriptions as $i)
        <article class="card mb-3 p-5" x-data="{ refus: false }">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center">
                <span class="grid h-12 w-12 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-sm font-bold text-white">{{ $i->initiales() }}</span>

                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-base font-bold">{{ $i->name }}</h3>
                        <span class="{{ $i->isChefDepartement() ? 'badge-cyan' : 'badge-blue' }}">{{ $i->libelleRole() }}</span>
                        @if ($i->departement)<span class="badge-slate">{{ $i->departement->code }}</span>@endif
                    </div>
                    <p class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
                        <span>{{ $i->email }}</span>
                        @if ($i->nom_classe)
                            <span class="inline-flex items-center gap-1.5"><x-icon name="users" class="h-4 w-4" />{{ $i->nom_classe }} · {{ $i->effectif }} étudiants</span>
                        @endif
                        @if ($i->departement)<span>{{ $i->departement->nom }}</span>@endif
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Inscrit(e) {{ $i->created_at->diffForHumans() }}</p>
                </div>

                <div class="flex shrink-0 gap-2">
                    <form method="POST" action="{{ route($prefixe.'.inscriptions.approuver', $i) }}">
                        @csrf
                        <button class="btn-success"><x-icon name="check" class="h-4 w-4" /> Approuver</button>
                    </form>
                    <button type="button" @click="refus = !refus" class="btn-secondary text-rose-600"><x-icon name="x-circle" class="h-4 w-4" /> Refuser</button>
                </div>
            </div>

            {{-- Refus avec motif --}}
            <form x-show="refus" x-cloak x-transition method="POST" action="{{ route($prefixe.'.inscriptions.refuser', $i) }}"
                  class="mt-4 flex flex-col gap-3 rounded-2xl bg-rose-50/60 p-4 sm:flex-row sm:items-end">
                @csrf
                <div class="flex-1">
                    <label class="label" for="motif-{{ $i->id }}">Motif du refus (transmis par e-mail)</label>
                    <input id="motif-{{ $i->id }}" name="motif_refus" maxlength="300" class="input" placeholder="Ex. : cette personne n'appartient pas à notre département">
                </div>
                <button class="btn-danger">Confirmer le refus</button>
            </form>
        </article>
    @empty
        <x-empty-state icon="check" title="Tout est à jour" text="Aucune inscription n'attend d'approbation pour le moment." />
    @endforelse
</x-app-layout>
