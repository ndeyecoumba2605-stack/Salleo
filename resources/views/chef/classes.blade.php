<x-app-layout title="Mes classes" eyebrow="Chef de département" :subtitle="'Responsables de classe du département '.$departement->nom.'.'">
    <x-slot name="actions">
        <a href="{{ route('chef.classes.export', request()->query()) }}" class="btn-secondary"><x-icon name="download" class="h-4 w-4" /> Exporter Excel</a>
    </x-slot>

    <form method="GET" class="mb-5">
        <div class="relative max-w-sm">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
            <input name="q" value="{{ request('q') }}" placeholder="Rechercher une classe ou un responsable…" class="input pl-10">
        </div>
    </form>

    @if ($classes->isEmpty())
        <x-empty-state icon="users" title="Aucun responsable" text="Aucun responsable de classe approuvé n'est encore rattaché à votre département." />
    @else
        <div class="card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="tbl">
                    <thead>
                        <tr><th>Classe</th><th>Responsable</th><th>E-mail</th><th class="text-center">Effectif</th><th class="text-center">À venir</th><th class="text-center">Effectuées</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($classes as $c)
                        <tr>
                            <td class="font-semibold">{{ $c->nom_classe ?: 'Non renseignée' }}</td>
                            <td>
                                <span class="inline-flex items-center gap-2">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-xs font-bold text-white">{{ $c->initiales() }}</span>
                                    {{ $c->name }}
                                </span>
                            </td>
                            <td class="text-slate-500">{{ $c->email }}</td>
                            <td class="text-center">{{ $c->effectif ?? '—' }}</td>
                            <td class="text-center font-semibold text-brand-600">{{ $c->a_venir }}</td>
                            <td class="text-center">{{ $c->total }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</x-app-layout>