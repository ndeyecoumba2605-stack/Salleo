<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#142d4e">
    <title>SALLEO · Réserver une salle de cours, sans tourner en rond</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans">
    {{-- Hero : un message, une action, un aperçu --}}
    <section class="bg-gradient-to-br from-navy-900 to-brand-700 text-white">
        <header class="mx-auto flex max-w-6xl items-center justify-between px-5 py-5 sm:px-8">
            <x-logo light />
            <nav class="flex items-center gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn bg-white text-navy-800 hover:bg-blue-50">Mon espace</a>
                @else
                    <a href="{{ route('login') }}" class="btn text-white hover:bg-white/10">Connexion</a>
                @endauth
            </nav>
        </header>

        <div class="mx-auto grid max-w-6xl items-center gap-12 px-5 pb-24 pt-14 sm:px-8 lg:grid-cols-2 lg:pt-20">
            <div>
                <h1 class="max-w-lg text-4xl font-extrabold leading-[1.1] tracking-tight text-white sm:text-5xl">
                    Réservez une salle de cours, sans tourner en rond.
                </h1>
                <p class="mt-5 max-w-md text-lg text-blue-50/90">
                    Voyez les salles libres, choisissez-en une adaptée à votre classe et réservez en quelques clics.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn bg-white px-6 py-3 text-navy-800 hover:bg-blue-50">Accéder à mon espace</a>
                    @else
                        <a href="{{ route('register') }}" class="btn bg-white px-6 py-3 text-navy-800 hover:bg-blue-50">Inscrire ma classe</a>
                        <a href="{{ route('login') }}" class="btn border border-white/30 px-6 py-3 text-white hover:bg-white/10">Se connecter</a>
                    @endauth
                </div>
            </div>

            {{-- Aperçu du produit --}}
            <div class="hidden lg:block" aria-hidden="true">
                <div class="rounded-3xl bg-white p-5 text-slate-700 shadow-pop">
                    <p class="text-sm font-semibold text-slate-500">Pour 45 étudiants · aujourd'hui, 10h–12h</p>
                    <div class="mt-3 flex items-center gap-4 rounded-2xl bg-brand-50 p-4 ring-1 ring-brand-200">
                        <span class="grid h-14 w-14 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-accent-500 text-lg font-extrabold text-white">A-102</span>
                        <div class="flex-1">
                            <p class="font-bold text-navy-800">60 places · Climatisée</p>
                            <p class="text-xs text-slate-500">Vidéoprojecteur · Wi-Fi · Prises</p>
                        </div>
                        <span class="badge-green">Recommandée</span>
                    </div>
                    <div class="mt-3 space-y-2">
                        @foreach ([['A-101', '30 places', 'Trop petite', 'badge-slate'], ['B-202', '80 places', 'Sur validation', 'badge-amber']] as [$s, $p, $b, $c])
                            <div class="flex items-center gap-4 rounded-2xl border border-slate-100 p-3">
                                <span class="grid h-11 w-11 place-items-center rounded-xl bg-slate-100 text-sm font-bold text-navy-800">{{ $s }}</span>
                                <p class="flex-1 text-sm font-semibold">{{ $p }}</p>
                                <span class="{{ $c }}">{{ $b }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Trois points, sans cartes --}}
    <section class="mx-auto max-w-6xl px-5 py-16 sm:px-8">
        <div class="grid gap-10 md:grid-cols-3">
            @foreach ([
                ['search', 'Trouvez', "Les salles libres selon la date, le créneau et l'effectif de votre classe."],
                ['shield', 'Réservez', "La disponibilité est revérifiée au moment de valider : pas de double réservation."],
                ['calendar', 'Suivez', "Confirmation et rappel par e-mail, et l'historique de vos réservations."],
            ] as [$i, $t, $d])
                <div class="flex gap-4">
                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-brand-50 text-brand-600"><x-icon :name="$i" class="h-5 w-5" /></span>
                    <div>
                        <h2 class="text-base font-bold">{{ $t }}</h2>
                        <p class="mt-1 text-sm leading-relaxed text-slate-500">{{ $d }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white py-6 text-center text-sm text-slate-500">
        SALLEO · Université Amadou Mahtar Mbow · Projet 2025-2026
    </footer>
</body>
</html>