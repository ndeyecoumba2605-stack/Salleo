<x-app-layout title="Mes classes" eyebrow="Chef de département" :subtitle="'Responsables de classe rattachés au département '.$departement->nom.'.'">
    <form method="GET" class="mb-5">
        <div class="relative max-w-sm">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ request('q') }}" placeholder="Rechercher une classe…" class="input pl-10">
        </div>
    </form>

    @if ($classes->isEmpty())
        <x-empty-state icon="users" title="Aucune classe" text="Aucun responsable de classe n'est encore rattaché à votre département." />
    @else
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($classes as $c)
                <article class="card p-5">
                    <div class="flex items-center gap-3">
                        <span class="grid h-11 w-11 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-sm font-bold text-white">{{ $c->initiales() }}</span>
                        <div class="min-w-0">
                            <h3 class="truncate font-bold">{{ $c->nom_classe ?: 'Classe non renseignée' }}</h3>
                            <p class="truncate text-xs text-slate-500">{{ $c->name }} · {{ $c->email }}</p>
                        </div>
                    </div>
                    <dl class="mt-4 grid grid-cols-3 gap-2 border-t border-slate-100 pt-4 text-center">
                        <div><dt class="text-[11px] text-slate-500">Effectif</dt><dd class="text-lg font-extrabold text-navy-800">{{ $c->effectif ?? '—' }}</dd></div>
                        <div><dt class="text-[11px] text-slate-500">À venir</dt><dd class="text-lg font-extrabold text-brand-600">{{ $c->a_venir }}</dd></div>
                        <div><dt class="text-[11px] text-slate-500">Effectuées</dt><dd class="text-lg font-extrabold text-navy-800">{{ $c->total }}</dd></div>
                    </dl>
                </article>
            @endforeach
        </div>
    @endif
</x-app-layout>
