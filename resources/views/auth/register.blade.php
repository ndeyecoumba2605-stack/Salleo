<x-guest-layout title="Inscrire ma classe" subtitle="Créez le compte du responsable de classe : il servira à rechercher et réserver les salles.">
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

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

        @if ($departements->isNotEmpty())
            <div>
                <x-input-label for="departement_id" value="Département" />
                <select id="departement_id" name="departement_id" class="input" required>
                    <option value="">Choisir le département de la classe…</option>
                    @foreach ($departements as $d)
                        <option value="{{ $d->id }}" @selected(old('departement_id') == $d->id)>{{ $d->nom }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('departement_id')" />
            </div>
        @endif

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
