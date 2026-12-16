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
        <div x-data="{ menu: false }" class="min-h-screen">
            {{-- Menu latéral (bureau) --}}
            <aside class="fixed inset-y-0 left-0 z-30 hidden w-64 lg:block">
                @include('layouts.sidebar')
            </aside>

            {{-- Menu latéral (mobile) --}}
            <div x-show="menu" x-cloak class="fixed inset-0 z-40 lg:hidden" @keydown.escape.window="menu = false">
                <div class="absolute inset-0 bg-navy-950/60 backdrop-blur-sm" @click="menu = false"></div>
                <aside x-show="menu" x-transition:enter="transition duration-200" x-transition:enter-start="-translate-x-full"
                       x-transition:leave="transition duration-150" x-transition:leave-end="-translate-x-full"
                       class="absolute inset-y-0 left-0 w-72 max-w-[85%]">
                    @include('layouts.sidebar')
                </aside>
            </div>

            <div class="lg:pl-64">
                {{-- Barre supérieure mobile --}}
                <header class="sticky top-0 z-20 flex items-center justify-between border-b border-slate-200 bg-white/85 px-4 py-3 backdrop-blur lg:hidden">
                    <button @click="menu = true" class="btn-ghost -ml-2 p-2" aria-label="Ouvrir le menu"><x-icon name="menu" class="h-6 w-6" /></button>
                    <x-logo />
                    <a href="{{ route('profile.edit') }}" class="grid h-9 w-9 place-items-center rounded-full bg-gradient-to-br from-brand-500 to-accent-500 text-xs font-bold text-white">{{ Auth::user()->initiales() }}</a>
                </header>

                <main class="mx-auto max-w-6xl px-4 py-6 sm:px-6 lg:px-8 lg:py-10">
                    {{-- Titre de page --}}
                    @if ($title || isset($header))
                        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
                            <div>
                                @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
                                @isset($header)
                                    {{ $header }}
                                @else
                                    <h1 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl">{{ $title }}</h1>
                                @endisset
                                @if ($subtitle)<p class="mt-1.5 max-w-2xl text-sm text-slate-500">{{ $subtitle }}</p>@endif
                            </div>
                            @isset($actions)<div class="flex flex-wrap items-center gap-2">{{ $actions }}</div>@endisset
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>

            {{-- Notifications (toasts) --}}
            <div class="pointer-events-none fixed right-4 top-4 z-50 flex w-[calc(100%-2rem)] max-w-sm flex-col gap-2 lg:top-6">
                <x-flash />
            </div>
        </div>
    </body>
</html>
