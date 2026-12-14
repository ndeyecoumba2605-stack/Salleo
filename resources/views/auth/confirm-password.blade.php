<x-guest-layout title="Zone sécurisée" subtitle="Confirmez votre mot de passe pour continuer.">
    <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="password" value="Mot de passe" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <x-primary-button class="w-full">Confirmer</x-primary-button>
    </form>
</x-guest-layout>
