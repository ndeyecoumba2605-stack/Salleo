@php
    // Mode test : pas de vrai e-mail, on affiche le lien de vérification à l'écran
    $lienTest = (config('salleo.mode_test') && ! app()->isProduction())
        ? \Illuminate\Support\Facades\URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(60),
            ['id' => auth()->id(), 'hash' => sha1(auth()->user()->getEmailForVerification())]
        )
        : null;
@endphp
<x-guest-layout title="Vérifiez votre e-mail" subtitle="Cliquez sur le lien que nous venons de vous envoyer. Votre compte sera ensuite soumis à l'approbation de l'administration ou de votre chef de département. Vous ne l'avez pas reçu ? Nous pouvons vous le renvoyer.">
    @if (session('status') == 'verification-link-sent')
        <x-auth-session-status class="mb-5" status="Un nouveau lien de vérification vient d'être envoyé." />
    @endif

    @if ($lienTest)
        <div class="mb-5 rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
            <p class="font-semibold">Mode test : aucun e-mail n'est envoyé.</p>
            <p class="mt-1 text-amber-800">Utilisez ce bouton à la place du lien reçu par e-mail.</p>
            <a href="{{ $lienTest }}" class="btn-primary mt-3 inline-flex">Confirmer mon e-mail</a>
        </div>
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
