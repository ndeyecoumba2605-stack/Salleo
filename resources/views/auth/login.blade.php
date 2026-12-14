<x-guest-layout title="Bon retour 👋" subtitle="Connectez-vous pour réserver ou gérer vos salles.">
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" placeholder="vous@exemple.com" />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div x-data="{ voir: false }">
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Mot de passe" />
                @if (Route::has('password.request'))
                    <a class="mb-1.5 text-xs font-semibold text-brand-600 hover:underline" href="{{ route('password.request') }}">Mot de passe oublié ?</a>
                @endif
            </div>
            <div class="relative">
                <x-text-input id="password" x-bind:type="voir ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="pr-16" />
                <button type="button" @click="voir = !voir" class="absolute inset-y-0 right-3 text-xs font-semibold text-slate-400 hover:text-slate-600" x-text="voir ? 'Masquer' : 'Afficher'">Afficher</button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-slate-600">
            <input id="remember_me" type="checkbox" name="remember" class="rounded border-slate-300 text-brand-600 focus:ring-accent-500">
            Rester connecté(e)
        </label>

        <x-primary-button class="w-full">Se connecter</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm text-slate-500">
        Pas encore de compte ?
        <a href="{{ route('register') }}" class="font-semibold text-brand-600 hover:underline">Inscrire ma classe</a>
    </p>
</x-guest-layout>
