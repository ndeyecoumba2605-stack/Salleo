<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="theme-color" content="#142d4e">

        <title>{{ $title ? $title.' · ' : '' }}{{ config('app.name', 'SALLEO') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans">
        <div class="grid min-h-screen lg:grid-cols-[minmax(0,5fr)_minmax(0,6fr)]">
            {{-- Panneau de marque --}}
            <aside class="relative hidden overflow-hidden bg-gradient-to-br from-navy-800 via-brand-700 to-accent-500 p-12 text-white lg:flex lg:flex-col lg:justify-between">
                <div class="pointer-events-none absolute -right-24 -top-24 h-96 w-96 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-16 h-96 w-96 rounded-full bg-white/5"></div>
                <a href="/" class="relative"><x-logo light size="lg" /></a>
                <div class="relative max-w-md">
                    <p class="text-3xl font-extrabold leading-tight tracking-tight">Réserver une salle de cours, sans tourner en rond.</p>
                    <ul class="mt-8 space-y-4 text-blue-50">
                        @foreach ([
                            ['search', 'Trouvez une salle libre en quelques clics'],
                            ['shield', 'Zéro double réservation, vérifié en temps réel'],
                            ['calendar', 'Confirmations et rappels par e-mail'],
                        ] as [$i, $t])
                            <li class="flex items-center gap-3">
                                <span class="grid h-9 w-9 place-items-center rounded-xl bg-white/15"><x-icon :name="$i" class="h-5 w-5" /></span>{{ $t }}
                            </li>
                        @endforeach
                    </ul>
                </div>
                <p class="relative text-sm text-blue-100/80">Université Amadou Mahtar Mbow · {{ date('Y') }}</p>
            </aside>

            {{-- Formulaire --}}
            <main class="flex flex-col justify-center px-5 py-10 sm:px-10">
                <div class="mx-auto w-full max-w-md">
                    <a href="/" class="mb-8 inline-block lg:hidden"><x-logo /></a>
                    @if ($title)
                        <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $title }}</h1>
                        @if ($subtitle)<p class="mt-2 text-sm text-slate-500">{{ $subtitle }}</p>@endif
                    @endif
                    <div class="{{ $title ? 'mt-8' : '' }}">{{ $slot }}</div>
                </div>
            </main>
        </div>
    </body>
</html>
