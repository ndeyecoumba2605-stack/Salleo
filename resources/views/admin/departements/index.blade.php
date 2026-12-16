<x-app-layout title="Départements" eyebrow="Référentiel" subtitle="Chaque département a un chef qui valide les demandes sur ses salles.">
    <x-slot name="actions">
        <a href="{{ route('admin.departements.create') }}" class="btn-primary"><x-icon name="plus" class="h-4 w-4" /> Nouveau département</a>
    </x-slot>

    @if ($departements->isEmpty())
        <x-empty-state icon="academic" title="Aucun département" text="Créez les départements de l'université pour y rattacher salles, classes et chefs." />
    @else
        <div class="grid gap-4 md:grid-cols-2">
            @foreach ($departements as $d)
                <article class="card p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-navy-800 text-xs font-extrabold text-white">{{ $d->code }}</span>
                            <div>
                                <h3 class="font-bold">{{ $d->nom }}</h3>
                                <p class="text-xs text-slate-500">
                                    @if ($d->chefs->isNotEmpty()) Chef : {{ $d->chefs->pluck('name')->join(', ') }}
                                    @else <span class="text-amber-600">Aucun chef de département</span> @endif
                                </p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center">
                            <a href="{{ route('admin.departements.edit', $d) }}" class="btn-ghost btn-sm" aria-label="Modifier"><x-icon name="pencil" class="h-4 w-4" /></a>
                            <x-confirm-form :action="route('admin.departements.destroy', $d)" method="DELETE"
                                title="Supprimer {{ $d->nom }} ?" message="Les salles et comptes rattachés ne seront pas supprimés : ils seront simplement détachés du département."
                                confirm="Supprimer"><x-slot name="trigger"><x-icon name="trash" class="h-4 w-4" /></x-slot></x-confirm-form>
                        </div>
                    </div>
                    <dl class="mt-4 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 text-center">
                        <div><dt class="text-xs text-slate-500">Salles</dt><dd class="text-xl font-extrabold text-navy-800">{{ $d->salles_count }}</dd></div>
                        <div><dt class="text-xs text-slate-500">Classes</dt><dd class="text-xl font-extrabold text-navy-800">{{ $d->responsables_count }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </div>
    @endif
</x-app-layout>
