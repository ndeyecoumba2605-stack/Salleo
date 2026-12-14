<x-guest-layout title="Vérifiez votre e-mail" subtitle="Cliquez sur le lien que nous venons de vous envoyer. Vous ne l'avez pas reçu ? Nous pouvons vous le renvoyer.">
    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-5" status="Un nouveau lien de vérification vient d'être envoyé." />
    @endif

    <div class="flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>Renvoyer l'e-mail</x-primary-button>
        </form>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Se déconnecter</button>
        </form>
    </div>
</x-guest-layout>
