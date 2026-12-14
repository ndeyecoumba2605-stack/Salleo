<x-guest-layout title="Mot de passe oublié" subtitle="Indiquez votre adresse e-mail : nous vous envoyons un lien pour en choisir un nouveau.">
    <x-auth-session-status class="mb-5" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="email" value="Adresse e-mail" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <x-primary-button class="w-full">Envoyer le lien</x-primary-button>
    </form>

    <p class="mt-8 text-center text-sm"><a href="{{ route('login') }}" class="font-semibold text-brand-600 hover:underline">← Retour à la connexion</a></p>
</x-guest-layout>
