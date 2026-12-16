{{--
    Bouton + fenêtre de confirmation (remplace confirm() du navigateur).
    <x-confirm-form :action="route(...)" method="DELETE" title="..." message="..." confirm="Supprimer">
        <x-slot name="trigger"> ... contenu du bouton déclencheur ... </x-slot>
    </x-confirm-form>
--}}
@props(['action', 'method' => 'POST', 'title' => 'Confirmer', 'message' => '', 'confirm' => 'Confirmer',
        'danger' => true, 'triggerClass' => 'btn-ghost btn-sm text-rose-600 hover:bg-rose-50'])
<span x-data="{ open: false }" class="inline-block">
    <button type="button" @click="open = true" {{ $attributes->merge(['class' => $triggerClass]) }}>
        {{ $trigger }}
    </button>

    <template x-teleport="body">
        <div x-show="open" x-cloak @keydown.escape.window="open = false"
             class="fixed inset-0 z-50 grid place-items-center p-4" role="dialog" aria-modal="true">
            <div class="absolute inset-0 bg-navy-950/50 backdrop-blur-sm" @click="open = false"></div>
            <div x-show="open" x-transition class="relative w-full max-w-md rounded-3xl bg-white p-6 shadow-pop">
                <span class="grid h-12 w-12 place-items-center rounded-2xl {{ $danger ? 'bg-rose-50 text-rose-600' : 'bg-brand-50 text-brand-600' }}">
                    <x-icon :name="$danger ? 'warning' : 'info'" class="h-6 w-6" />
                </span>
                <h3 class="mt-4 text-lg font-bold">{{ $title }}</h3>
                <p class="mt-1.5 text-sm text-slate-500">{{ $message }}</p>
                <form method="POST" action="{{ $action }}" class="mt-6 flex justify-end gap-2">
                    @csrf
                    @if (strtoupper($method) !== 'POST') @method($method) @endif
                    <button type="button" @click="open = false" class="btn-secondary">Retour</button>
                    <button type="submit" class="{{ $danger ? 'btn-danger' : 'btn-primary' }}">{{ $confirm }}</button>
                </form>
            </div>
        </div>
    </template>
</span>
