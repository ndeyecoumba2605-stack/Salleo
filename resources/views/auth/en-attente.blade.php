<x-guest-layout
    :title="$user->estRefuse() ? 'Inscription refusée' : 'Compte en attente d\'approbation'"
    :subtitle="$user->estRefuse()
        ? 'Votre demande n\'a pas été retenue.'
        : 'Votre adresse e-mail est confirmée. Il ne reste plus qu\'à faire approuver votre compte.'">

    @if ($user->estRefuse())
        <div class="rounded-2xl bg-rose-50 p-4 text-sm text-rose-800 ring-1 ring-rose-200">
            <p class="font-semibold">Votre inscription a été refusée.</p>
            @if ($user->motif_refus_compte)
                <p class="mt-1">Motif : {{ $user->motif_refus_compte }}</p>
            @endif
            <p class="mt-2 text-rose-700">Rapprochez-vous de l'administration pour en savoir plus.</p>
        </div>
    @else
        <div class="rounded-2xl bg-amber-50 p-4 text-sm text-amber-900 ring-1 ring-amber-200">
            <p class="font-semibold">En attente de {{ $user->libelleValidateur() }}.</p>
            <p class="mt-1 text-amber-800">Vous recevrez un e-mail dès que la décision sera prise. Vous pourrez alors vous connecter et utiliser SALLEO.</p>
        </div>
    @endif

    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button type="submit" class="text-sm font-semibold text-slate-500 hover:text-slate-800">Se déconnecter</button>
    </form>
</x-guest-layout>
