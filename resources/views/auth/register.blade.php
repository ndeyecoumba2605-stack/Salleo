<x-guest-layout title="Créer un compte" subtitle="Après confirmation de votre e-mail, votre compte doit être approuvé avant de pouvoir réserver ou gérer des salles.">
    <form method="POST" action="{{ route('register') }}" class="space-y-4"
          x-data="{ role: '{{ old('role', 'responsable') }}' }">
        @csrf

        <div>
            <span class="label">Je m'inscris comme</span>
            <div class="grid gap-2 sm:grid-cols-2">
                <label class="cursor-pointer rounded-2xl border border-slate-200 p-3 text-sm font-semibold transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                    <input type="radio" name="role" value="responsable" x-model="role" class="sr-only"> Responsable de classe
                    <span class="mt-0.5 block text-xs font-normal text-slate-500">Approuvé par votre chef de département</span>
                </label>
                <label class="cursor-pointer rounded-2xl border border-slate-200 p-3 text-sm font-semibold transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50 has-[:checked]:text-brand-700">
                    <input type="radio" name="role" value="chef_departement" x-model="role" class="sr-only"> Chef de département
                    <span class="mt-0.5 block text-xs font-normal text-slate-500">Approuvé par l'administration</span>
                </label>
            </div>
            <x-input-error :messages="$errors->get('role')" />
        </div>

        <div>
            <x-input-label for="name" value="Nom complet" />
            <x-text-input id="name" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        @if ($departements->isNotEmpty())
            <div>
                <x-input-label for="departement_id" value="Département" />
                <select id="departement_id" name="departement_id" class="input" required>
                    <option value="">Choisir le département…</option>
                    @foreach ($departements as $d)
                        <option value="{{ $d->id }}" @selected(old('departement_id') == $d->id)>{{ $d->nom }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('departement_id')" />
            </div>
        @endif

        <template x-if="role === 'responsable'">
            <div class="grid gap-4 sm:grid-cols-5">
                <div class="sm:col-span-3">
                    <x-input-label for="nom_classe" value="Nom de la classe" />
                    <x-text-input id="nom_classe" type="text" name="nom_classe" :value="old('nom_classe')" required placeholder="L3 Informatique" />
                    <x-input-error :messages="$errors->get('nom_classe')" />
                </div>
                <div class="sm:col-span-2">
                    <x-input-label for="effectif" value="Effectif" />
                    <x-text-input id="effectif" type="number" name="effectif" :value="old('effectif')" min="1" required />
                    <x-input-error :messages="$errors->get('effectif')" />
                </div>
            </div>
        </template>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <x-input-label for="password" value="Mot de passe" />
                <x-text-input id="password" type="password" name="password" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" />
            </div>
            <div>
                <x-input-label for="password_confirmation" value="Confirmation" />
                <x-text-input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" />
            </div>
        </div>

        <x-primary-button class="w-full">Créer mon compte</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Déjà inscrit(e) ?
        <a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">Se connecter</a>
    </p>
</x-guest-layout>
