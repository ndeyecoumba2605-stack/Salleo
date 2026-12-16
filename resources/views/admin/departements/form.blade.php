<x-app-layout :title="$departement->exists ? 'Modifier '.$departement->nom : 'Nouveau département'" eyebrow="Référentiel">
    <form method="POST" class="card card-pad max-w-xl"
          action="{{ $departement->exists ? route('admin.departements.update', $departement) : route('admin.departements.store') }}">
        @csrf
        @if ($departement->exists) @method('PUT') @endif

        <div class="space-y-5">
            <div>
                <x-input-label for="nom" value="Nom du département" />
                <x-text-input id="nom" name="nom" :value="old('nom', $departement->nom)" required placeholder="Informatique" />
                <x-input-error :messages="$errors->get('nom')" />
            </div>
            <div>
                <x-input-label for="code" value="Code court" />
                <x-text-input id="code" name="code" :value="old('code', $departement->code)" required maxlength="10" placeholder="INFO" class="uppercase" />
                <p class="hint">Utilisé dans les menus et les badges (10 caractères maximum).</p>
                <x-input-error :messages="$errors->get('code')" />
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-2 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.departements.index') }}" class="btn-secondary">Annuler</a>
            <x-primary-button>Enregistrer</x-primary-button>
        </div>
    </form>
</x-app-layout>
