<x-app-layout :title="$utilisateur->exists ? 'Modifier '.$utilisateur->name : 'Nouveau compte'" eyebrow="Référentiel">
    <form method="POST" class="card card-pad max-w-2xl"
          action="{{ $utilisateur->exists ? route('admin.utilisateurs.update', $utilisateur) : route('admin.utilisateurs.store') }}"
          x-data="{ role: '{{ old('role', $utilisateur->role) }}' }">
        @csrf
        @if ($utilisateur->exists) @method('PUT') @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <span class="label">Rôle</span>
                <div class="grid gap-2 sm:grid-cols-3">
                    @foreach ($roles as $k => $l)
                        <label class="cursor-pointer rounded-2xl border border-slate-200 p-3 text-sm font-semibold transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                            <input type="radio" name="role" value="{{ $k }}" x-model="role" class="sr-only"> {{ $l }}
                        </label>
                    @endforeach
                </div>
                <x-input-error :messages="$errors->get('role')" />
            </div>

            <div>
                <x-input-label for="name" value="Nom complet" />
                <x-text-input id="name" name="name" :value="old('name', $utilisateur->name)" required />
                <x-input-error :messages="$errors->get('name')" />
            </div>
            <div>
                <x-input-label for="email" value="Adresse e-mail" />
                <x-text-input id="email" type="email" name="email" :value="old('email', $utilisateur->email)" required />
                <x-input-error :messages="$errors->get('email')" />
            </div>

            <div class="sm:col-span-2" x-show="role !== 'admin'" x-cloak>
                <x-input-label for="departement_id" value="Département" />
                <select id="departement_id" name="departement_id" class="input">
                    <option value="">—</option>
                    @foreach ($departements as $d)<option value="{{ $d->id }}" @selected(old('departement_id', $utilisateur->departement_id) == $d->id)>{{ $d->nom }}</option>@endforeach
                </select>
                <p class="hint" x-show="role === 'chef_departement'">Un chef de département valide les demandes sur les salles de ce département.</p>
                <x-input-error :messages="$errors->get('departement_id')" />
            </div>

            <template x-if="role === 'responsable'">
                <div class="grid gap-5 sm:col-span-2 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <x-input-label for="nom_classe" value="Nom de la classe" />
                        <x-text-input id="nom_classe" name="nom_classe" :value="old('nom_classe', $utilisateur->nom_classe)" />
                        <x-input-error :messages="$errors->get('nom_classe')" />
                    </div>
                    <div>
                        <x-input-label for="effectif" value="Effectif" />
                        <x-text-input id="effectif" type="number" min="1" name="effectif" :value="old('effectif', $utilisateur->effectif)" />
                        <x-input-error :messages="$errors->get('effectif')" />
                    </div>
                </div>
            </template>

            <div class="sm:col-span-2">
                <x-input-label for="password" :value="$utilisateur->exists ? 'Nouveau mot de passe (facultatif)' : 'Mot de passe initial'" />
                <x-text-input id="password" type="password" name="password" autocomplete="new-password" :required="! $utilisateur->exists" />
                <x-input-error :messages="$errors->get('password')" />
            </div>
        </div>

        <div class="mt-8 flex justify-end gap-2 border-t border-slate-100 pt-5">
            <a href="{{ route('admin.utilisateurs.index') }}" class="btn-secondary">Annuler</a>
            <x-primary-button>Enregistrer</x-primary-button>
        </div>
    </form>
</x-app-layout>
