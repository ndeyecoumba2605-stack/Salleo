<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#142d4e">
    <title>SALLEO · Réserver une salle de cours, sans tourner en rond</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased selection:bg-brand-600 selection:text-white">

    {{-- Header flottant semi-transparent --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-navy-900 via-navy-900 to-brand-700 text-white">
        {{-- Motif décoratif subtil en arrière-plan --}}
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.08),transparent_50%)]"></div>
        <div class="pointer-events-none absolute -bottom-24 -left-24 h-96 w-96 rounded-full bg-brand-500/20 blur-3xl"></div>

        <header class="relative z-10 border-b border-white/10 bg-navy-900/40 backdrop-blur-md">
            <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4 sm:px-8">
                <a href="{{ url('/') }}" class="transition hover:opacity-90">
                    <x-logo light />
                </a>

                <nav class="flex items-center gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2 text-sm font-semibold text-navy-900 shadow-sm transition hover:bg-blue-50">
                            <span>Mon espace</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn rounded-xl px-4 py-2 text-sm font-medium text-blue-100 transition hover:bg-white/10 hover:text-white">
                            Connexion
                        </a>
                        <a href="{{ route('register') }}" class="btn hidden rounded-xl bg-white px-4 py-2 text-sm font-semibold text-navy-900 shadow-sm transition hover:bg-blue-50 sm:inline-flex">
                            Créer un compte
                        </a>
                    @endauth
                </nav>
            </div>
        </header>

        {{-- Hero Section --}}
        <section class="relative z-10 mx-auto grid max-w-6xl items-center gap-12 px-5 pb-24 pt-12 sm:px-8 lg:grid-cols-12 lg:pb-28 lg:pt-20">
            
            {{-- Colonne de gauche : Accroche & Actions --}}
            <div class="lg:col-span-6">
                <div class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-medium text-blue-100 backdrop-blur-sm">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                    <span>Campus UAM · Gestion des salles en temps réel</span>
                </div>

                <h1 class="mt-6 text-4xl font-extrabold leading-[1.12] tracking-tight text-white sm:text-5xl lg:text-[3.25rem]">
                    Réservez une salle de cours, <span class="text-blue-200">sans tourner en rond.</span>
                </h1>

                <p class="mt-5 max-w-lg text-base leading-relaxed text-blue-100/90 sm:text-lg">
                    Consultez instantanément les salles libres sur le campus, filtrez selon l'effectif de votre classe et validez votre créneau en quelques clics.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3.5">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-navy-900 shadow-lg shadow-navy-900/30 transition hover:-translate-y-0.5 hover:bg-blue-50">
                            <span>Accéder à mon espace</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn inline-flex items-center gap-2 rounded-xl bg-white px-6 py-3.5 text-sm font-bold text-navy-900 shadow-lg shadow-navy-900/30 transition hover:-translate-y-0.5 hover:bg-blue-50">
                            <span>Inscrire ma classe</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                        <a href="{{ route('login') }}" class="btn rounded-xl border border-white/25 bg-white/5 px-6 py-3.5 text-sm font-semibold text-white backdrop-blur-sm transition hover:bg-white/15">
                            Se connecter
                        </a>
                    @endauth
                </div>

                {{-- Micro-arguments de confiance --}}
                <div class="mt-10 flex flex-wrap items-center gap-6 border-t border-white/10 pt-6 text-xs font-medium text-blue-200">
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                        <span>Zéro conflit d'horaire</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="flex h-5 w-5 items-center justify-center rounded-full bg-emerald-400/20 text-emerald-300">✓</span>
                        <span>Confirmation immédiate</span>
                    </div>
                </div>
            </div>

            {{-- Colonne de droite : Aperçu interactif (Mockup UI) --}}
            <div class="lg:col-span-6" aria-hidden="true">
                <div class="relative mx-auto max-w-lg lg:max-w-none">
                    {{-- Halo lumineux derrière la carte --}}
                    <div class="absolute -inset-1 rounded-[2rem] bg-gradient-to-tr from-brand-400/30 to-white/20 blur-xl"></div>

                    <div class="relative overflow-hidden rounded-3xl border border-white/20 bg-white p-6 text-slate-700 shadow-2xl">
                        {{-- Barre supérieure façon fenêtre d'application --}}
                        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                            <div class="flex items-center gap-2">
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                                <span class="h-2.5 w-2.5 rounded-full bg-slate-200"></span>
                            </div>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                Aujourd'hui · 10h00 – 12h00 · 45 étudiants
                            </span>
                        </div>

                        <div class="mt-4 flex items-center justify-between">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Résultats disponibles</p>
                            <span class="text-xs font-medium text-brand-600">3 salles analysées</span>
                        </div>

                        {{-- Carte Recommandée --}}
                        <div class="mt-3 rounded-2xl border-2 border-brand-500/30 bg-brand-50/60 p-4 shadow-sm">
                            <div class="flex items-center gap-4">
                                <div class="grid h-14 w-14 shrink-0 place-items-center rounded-2xl bg-gradient-to-br from-brand-600 to-accent-500 text-lg font-extrabold text-white shadow-md">
                                    A-102
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate font-bold text-navy-900">Bâtiment A · 60 places</p>
                                        <span class="badge-green shrink-0">Recommandée</span>
                                    </div>
                                    <div class="mt-1.5 flex flex-wrap gap-1.5 text-[11px] font-medium text-slate-600">
                                        <span class="rounded-md bg-white px-2 py-0.5 shadow-2xs">Climatisée</span>
                                        <span class="rounded-md bg-white px-2 py-0.5 shadow-2xs">Vidéoprojecteur</span>
                                        <span class="rounded-md bg-white px-2 py-0.5 shadow-2xs">Wi-Fi</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Autres salles --}}
                        <div class="mt-3 space-y-2.5">
                            @foreach ([
                                ['A-101', 'Bâtiment A · 30 places', 'Capacité insuffisante', 'Trop petite', 'badge-slate'],
                                ['B-202', 'Bâtiment B · 80 places', 'Amphithéâtre secondaire', 'Sur validation', 'badge-amber']
                            ] as [$salle, $capacite, $sousTitre, $badge, $badgeClass])
                                <div class="flex items-center gap-4 rounded-2xl border border-slate-100 bg-slate-50/50 p-3.5 transition">
                                    <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-white text-sm font-bold text-navy-800 shadow-2xs ring-1 ring-slate-200/70">
                                        {{ $salle }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="truncate text-sm font-bold text-slate-800">{{ $capacite }}</p>
                                        <p class="truncate text-xs text-slate-500">{{ $sousTitre }}</p>
                                    </div>
                                    <span class="{{ $badgeClass }} shrink-0">{{ $badge }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    {{-- Section : Comment ça marche --}}
    <section class="mx-auto max-w-6xl px-5 py-20 sm:px-8">
        <div class="mx-auto max-w-2xl text-center">
            <span class="text-xs font-bold uppercase tracking-widest text-brand-600">Simple & Rapide</span>
            <h2 class="mt-2 text-2xl font-extrabold tracking-tight text-navy-900 sm:text-3xl">
                Comment fonctionne SALLEO ?
            </h2>
            <p class="mt-3 text-base text-slate-500">
                Un processus pensé pour les délégués de classe et les enseignants, de la recherche jusqu'à l'entrée en salle.
            </p>
        </div>

        <div class="mt-14 grid gap-8 md:grid-cols-3">
            @foreach ([
                ['01', 'search', 'Trouvez', "Filtrez les salles libres selon la date, le créneau horaire, les équipements et l'effectif exact de votre classe."],
                ['02', 'shield', 'Réservez', "La disponibilité est verrouillée et revérifiée au moment de la validation : aucun risque de double réservation."],
                ['03', 'calendar', 'Suivez', "Recevez votre confirmation et vos rappels par e-mail, et retrouvez tout votre historique depuis votre tableau de bord."],
            ] as [$step, $icon, $title, $desc])
                <div class="group relative rounded-3xl border border-slate-200/80 bg-white p-8 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-brand-200 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white">
                            <x-icon :name="$icon" class="h-6 w-6" />
                        </span>
                        <span class="text-3xl font-extrabold text-slate-100 transition group-hover:text-brand-100">
                            {{ $step }}
                        </span>
                    </div>

                    <h3 class="mt-6 text-lg font-bold text-navy-900">{{ $title }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-500">{{ $desc }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Bandeau CTA final --}}
    <section class="mx-auto max-w-6xl px-5 pb-20 sm:px-8">
        <div class="relative overflow-hidden rounded-3xl bg-navy-900 px-6 py-12 text-center text-white shadow-xl sm:px-12 sm:py-16">
            <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_bottom_left,rgba(59,130,246,0.25),transparent_60%)]"></div>
            <div class="relative z-10 mx-auto max-w-2xl">
                <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">
                    Prêt à planifier votre prochain cours ?
                </h2>
                <p class="mt-3 text-sm text-blue-100/90 sm:text-base">
                    Rejoignez la plateforme dédiée aux classes de l'Université Amadou Mahtar Mbow.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-4">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn rounded-xl bg-white px-6 py-3 text-sm font-bold text-navy-900 shadow-sm transition hover:bg-blue-50">
                            Ouvrir mon tableau de bord
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn rounded-xl bg-white px-6 py-3 text-sm font-bold text-navy-900 shadow-sm transition hover:bg-blue-50">
                            Inscrire ma classe maintenant
                        </a>
                        <a href="{{ route('login') }}" class="btn rounded-xl border border-white/25 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            J'ai déjà un compte
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    {{-- Footer professionnel --}}
    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-4 px-5 py-8 text-sm text-slate-500 sm:flex-row sm:px-8">
            <div class="flex items-center gap-3">
                <x-logo />
                <span class="hidden text-slate-300 sm:inline">|</span>
                <span class="text-xs sm:text-sm">Université Amadou Mahtar Mbow</span>
            </div>
            <p class="text-xs text-slate-400">
                Projet académique 2025–2026 · Tous droits réservés
            </p>
        </div>
    </footer>

</body>
</html>