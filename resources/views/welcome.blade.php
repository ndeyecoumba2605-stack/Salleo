@php
    // Icônes propres à cette page (les autres viennent de <x-icon>)
    $traits = [
        'Vidéoprojecteur' => 'M3.5 8h17a1 1 0 0 1 1 1v6a1 1 0 0 1-1 1h-17a1 1 0 0 1-1-1V9a1 1 0 0 1 1-1ZM18 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM5.5 11.5h3M6 16v2m12-2v2',
        'Climatisation' => 'M12 2.5v19M3.8 7.25l16.4 9.5M20.2 7.25l-16.4 9.5M9.5 4 12 6.5 14.5 4M9.5 20l2.5-2.5 2.5 2.5',
        'Prises électriques' => 'M9 3v5m6-5v5M6.5 8h11v3a5.5 5.5 0 0 1-11 0V8ZM12 16.5V21',
        'Wi-Fi' => 'M8.288 15.038a5.25 5.25 0 0 1 7.424 0M5.106 11.856c3.807-3.808 9.98-3.808 13.788 0M1.924 8.674c5.565-5.565 14.587-5.565 20.152 0M12 18.5h.01',
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0c2145">
    <title>SALLEO · Réserver une salle de cours, sans tourner en rond</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white font-sans">
    <header class="mx-auto flex max-w-[1320px] items-center justify-between px-5 py-4 sm:px-10">
        <a href="{{ url('/') }}"><x-logo /></a>
        <nav class="flex items-center gap-2 sm:gap-4">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-primary">Mon espace <span aria-hidden="true">→</span></a>
            @else
                <a href="{{ route('login') }}" class="btn px-3 text-brand-700 hover:bg-brand-50">Connexion</a>
                <a href="{{ route('register') }}" class="btn-primary hidden sm:inline-flex">Créer un compte</a>
            @endauth
        </nav>
    </header>

    <main class="mx-auto max-w-[1320px] px-5 sm:px-10">
        {{-- Accroche et aperçu --}}
        <section class="grid items-center gap-10 pb-12 pt-6 lg:grid-cols-[minmax(0,5fr)_minmax(0,7fr)] lg:gap-8">
            <div class="relative z-10">
                <p class="text-sm font-semibold text-brand-700 sm:text-base">Campus UAM • Gestion des salles en temps réel</p>
                <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight sm:text-[2.6rem] lg:text-3xl xl:text-[2.3rem]">Réservez une salle de cours, <span class="sm:block">sans tourner en rond.</span></h1>
                <p class="mt-4 max-w-xl text-base leading-relaxed text-slate-600">
                    Consultez instantanément les salles libres sur le campus, filtrez selon l'effectif de votre classe et validez votre créneau en quelques clics.
                </p>
                <div class="mt-7 flex flex-wrap gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn-primary px-7 py-3">Accéder à mon espace <span aria-hidden="true">→</span></a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary px-7 py-3">Inscrire ma classe <span aria-hidden="true">→</span></a>
                        <a href="{{ route('login') }}" class="btn border border-brand-500 bg-white text-brand-700 hover:bg-brand-50 px-7 py-3">Se connecter</a>
                    @endauth
                </div>
                <ul class="mt-6 flex flex-wrap gap-x-6 gap-y-2 text-sm text-slate-600">
                    @foreach (["Zéro conflit d'horaire", 'Confirmation immédiate'] as $atout)
                        <li class="inline-flex items-center gap-2"><svg class="h-4 w-4 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m4.5 12.75 6 6 9-13.5"/></svg>{{ $atout }}</li>
                    @endforeach
                </ul>
            </div>

            {{-- Aperçu illustratif de l'application --}}
            <div class="relative select-none" aria-hidden="true">
                <div class="absolute -inset-4 rounded-[2rem] bg-brand-100/60 blur-2xl"></div>
                <div class="relative flex overflow-hidden rounded-xl border border-slate-200 bg-white shadow-pop">
                    <div class="hidden w-36 shrink-0 border-r border-slate-100 p-3 xl:block">
                        <x-logo class="origin-left scale-75" />
                        <ul class="mt-3 space-y-1 text-[11px] font-medium text-navy-900">
                            @foreach ([['search', 'Rechercher', true], ['calendar', 'Réservations', false], ['clock', 'Historique', false], ['building', 'Salles', false]] as [$ic, $t, $on])
                                <li class="flex items-center gap-2 rounded-md px-2 py-2 {{ $on ? 'bg-brand-100 text-brand-700' : '' }}"><x-icon :name="$ic" class="h-3.5 w-3.5" />{{ $t }}</li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="min-w-0 flex-1 p-4 sm:pr-48">
                        <p class="text-sm font-semibold text-navy-900">Vue d'ensemble</p>
                        <div class="mt-3 flex flex-wrap gap-2 text-[11px] font-medium text-navy-900">
                            @foreach ([['calendar', '17/12/2026'], ['clock', '10:00 - 12:00'], ['users', '45 personnes']] as [$ic, $t])
                                <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-md border border-slate-200 px-2 py-1.5"><x-icon :name="$ic" class="h-3.5 w-3.5 text-brand-600" />{{ $t }}</span>
                            @endforeach
                        </div>

                        @php
                            $etats = [
                                'L' => ['Libre', 'bg-green-50 text-green-700'],
                                'R' => ['Réservée', 'bg-rose-50 text-rose-700'],
                                'A' => ['En attente', 'bg-amber-100 text-amber-800'],
                            ];
                            $lignes = [['A-101', 30, 'RLRL'], ['A-102', 60, 'RLLL'], ['A-201', 24, 'LLAL'], ['B-101', 25, 'LRLL'], ['B-202', 80, 'ALRR'], ['C-301', 40, 'LLLR']];
                        @endphp
                        <div class="mt-3 grid grid-cols-[3.6rem_repeat(4,minmax(0,1fr))] gap-1 text-[10px]">
                            <span class="py-1 font-medium text-slate-500">Salles</span>
                            @foreach (['8h-10h', '10h-12h', '14h-16h', '16h-18h'] as $h)<span class="py-1 text-center font-medium text-navy-900">{{ $h }}</span>@endforeach
                            @foreach ($lignes as [$nom, $places, $cases])
                                <span class="rounded-l-md py-1.5 pl-1.5 leading-tight {{ $nom === 'A-102' ? 'bg-brand-100' : '' }}"><b class="block text-[11px] font-semibold text-navy-900">{{ $nom }}</b><span class="text-slate-500">{{ $places }} pl.</span></span>
                                @foreach (str_split($cases) as $c => $e)
                                    <span class="grid place-items-center rounded-md font-medium {{ $etats[$e][1] }} {{ $nom === 'A-102' && $c === 1 ? 'ring-2 ring-inset ring-brand-600' : '' }}"><span class="max-w-full truncate px-0.5">{{ $etats[$e][0] }}</span></span>
                                @endforeach
                            @endforeach
                        </div>
                    </div>

                    {{-- Fiche de la salle recommandée --}}
                    <div class="absolute bottom-4 right-4 top-12 hidden w-44 flex-col rounded-xl border border-slate-200 bg-white p-2.5 shadow-pop sm:flex">
                        {{-- Pour une vraie photo : déposez-la dans public/images/salle.jpg --}}
                        @if (file_exists(public_path('images/salle.jpg')))
                            <img src="{{ asset('images/salle.jpg') }}" alt="" class="min-h-0 w-full flex-1 rounded-lg object-cover">
                        @else
                            <svg class="min-h-0 w-full flex-1 rounded-lg" viewBox="0 0 160 100" preserveAspectRatio="xMidYMid slice">
                                <path fill="#eef3f8" d="M0 0h160v100H0z"/><path fill="#dfe7ef" d="M0 0h160l-30 18H30z"/><path fill="#c9b393" d="M0 100 30 62h100l30 38z"/>
                                <path fill="#f8fafc" d="M30 18h100v44H30z"/><path fill="#fff" stroke="#b9c7d6" d="M52 25h56v26H52z"/><path fill="#bcd7f6" d="M4 16l18 8v32L4 66zM156 16l-18 8v32l18 10z"/>
                                <path stroke="#fff" stroke-width="1.5" d="M13 20v41M147 20v41M4 41l18-1M156 41l-18-1"/>
                                <path fill="#fff6d6" d="M50 5h20l3 5H47zM90 5h20l3 5H87z"/>
                                @foreach ([[62, 24, 5], [72, 30, 6], [85, 38, 8]] as [$y, $l, $ht])
                                    @foreach ([-1.15, 0, 1.15] as $k)
                                        <path fill="#8a6a44" d="M{{ 80 + $k * ($l + 6) - $l / 2 }} {{ $y }}h{{ $l }}v{{ $ht / 2 }}h-{{ $l }}z"/>
                                        <path fill="#33475f" d="M{{ 80 + $k * ($l + 6) - $l / 3 }} {{ $y + $ht / 2 }}h1.4v{{ $ht }}h-1.4zM{{ 80 + $k * ($l + 6) + $l / 3 }} {{ $y + $ht / 2 }}h1.4v{{ $ht }}h-1.4z"/>
                                    @endforeach
                                @endforeach
                            </svg>
                        @endif
                        <p class="mt-2 text-lg font-bold leading-tight text-navy-900">A-102</p>
                        <p class="text-[11px] text-slate-500">60 places</p>
                        <span class="badge-green mt-1.5 self-start px-2 py-0.5 text-[10px]"><x-icon name="star" class="h-3 w-3 fill-current" />Recommandée</span>
                        <ul class="mt-2 space-y-1 text-[11px] text-slate-600">
                            @foreach (['Vidéoprojecteur', 'Climatisation', 'Prises électriques', 'Wi-Fi'] as $eq)
                                <li class="flex items-center gap-1.5"><svg class="h-3.5 w-3.5 text-navy-900" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $traits[$eq] }}"/></svg>{{ $eq }}</li>
                            @endforeach
                        </ul>
                        <span class="btn-primary mt-2.5 px-2 py-2 text-[11px]">Réserver cette salle</span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Comment ça marche --}}
        <section class="pb-8">
            <h2 class="text-center text-2xl font-bold tracking-tight">Comment fonctionne SALLEO&nbsp;?</h2>
            <ol class="mx-auto mt-6 grid max-w-[1240px] gap-5 md:grid-cols-3">
                @foreach ([
                    ['01', 'Trouvez', "Filtrez les salles libres selon la date, le créneau, les équipements et l'effectif de votre classe."],
                    ['02', 'Réservez', 'La disponibilité est revérifiée au moment de la validation : aucun risque de double réservation.'],
                    ['03', 'Suivez', 'Recevez votre confirmation et vos rappels par e-mail, et retrouvez tout votre historique.'],
                ] as [$etape, $titre, $texte])
                    <li class="card flex items-center gap-5 p-5">
                        <span class="grid h-16 w-16 shrink-0 place-items-center rounded-full bg-brand-50 text-2xl font-bold text-brand-600">{{ $etape }}</span>
                        <div>
                            <h3 class="text-lg font-semibold text-brand-800">{{ $titre }}</h3>
                            <p class="mt-1 text-sm leading-relaxed text-slate-600">{{ $texte }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>
        </section>

        {{-- Appel à l'action --}}
        <section class="mb-10 flex flex-col items-center gap-6 rounded-xl border border-brand-100 bg-gradient-to-r from-brand-50 to-[#f4f9ff] px-6 py-6 text-center lg:flex-row lg:px-12 lg:py-5 lg:text-left">
            <svg class="h-20 w-24 shrink-0" viewBox="0 0 96 80" fill="none" aria-hidden="true">
                <path fill="#8bbbee" d="M14 72 22 14h60l8 58z"/><path fill="#fff" d="M10 70 18 16h58l6 54z"/><path fill="#4f97e0" d="M18 16h58l1.6 12H16.2z"/>
                <path stroke="#123860" stroke-width="2.5" stroke-linecap="round" d="M28 10v10M41 10v10M54 10v10M67 10v10"/>
                <path fill="#bcd7f6" d="M20 34h10v8H19zM35 34h10v8H34.5zM50 34h10v8H50zM65 34h9l1 8H65zM18 47h11v8H17zM34 47h11v8H34zM50 47h10v8H50zM16 60h12v6H15.5zM33 60h12v6H33z"/>
                <circle cx="72" cy="58" r="10" fill="#fff" stroke="#22a0c8" stroke-width="2.5"/><path stroke="#22a0c8" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" d="m67.5 58 3.5 3.5 6-7"/>
            </svg>
            <h2 class="flex-1 text-2xl font-bold tracking-tight !text-brand-800">Prêt à planifier votre prochain cours&nbsp;?</h2>
            <div class="flex flex-wrap justify-center gap-4">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary px-6 py-3">Ouvrir mon tableau de bord</a>
                @else
                    <a href="{{ route('register') }}" class="btn-primary px-6 py-3">Inscrire ma classe maintenant</a>
                    <a href="{{ route('login') }}" class="btn border border-brand-500 bg-white text-brand-700 hover:bg-brand-50 px-6 py-3">J'ai déjà un compte</a>
                @endauth
            </div>
        </section>
    </main>

    <footer class="mx-auto flex max-w-[1320px] flex-wrap justify-between gap-2 px-5 pb-6 text-xs text-slate-500 sm:px-10">
        <span>Université Amadou Mahtar Mbow</span>
        <span>Projet académique 2025–2026</span>
    </footer>
</body>
</html>
