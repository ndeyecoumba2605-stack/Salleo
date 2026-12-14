<x-app-layout title="Trouver une salle" eyebrow="Réservation"
    subtitle="Indiquez votre créneau et votre effectif : SALLEO vous propose la salle la mieux adaptée.">

    @php
        $u = auth()->user();
        $v = fn ($k, $d = null) => old($k, $criteres[$k] ?? $d);
    @endphp

    <form method="GET" class="card card-pad"
          x-data="{ debut: '{{ $v('heure_debut', '10:00') }}', fin: '{{ $v('heure_fin', '12:00') }}',
                    duree(h) { const [a, b] = this.debut.split(':').map(Number); const t = a * 60 + b + h * 60;
                               this.fin = String(Math.min(Math.floor(t / 60), 23)).padStart(2, '0') + ':' + String(t % 60).padStart(2, '0'); } }">
        <div class="grid grid-cols-2 gap-5 lg:grid-cols-12">
            <div class="col-span-2 lg:col-span-3">
                <x-input-label for="date" value="Date" />
                <x-text-input id="date" name="date" type="date" min="{{ now()->toDateString() }}" :value="$v('date', now()->toDateString())" required />
                <x-input-error :messages="$errors->get('date')" />
            </div>
            <div class="lg:col-span-2">
                <x-input-label for="heure_debut" value="Début" />
                <x-text-input id="heure_debut" name="heure_debut" type="time" x-model="debut" required />
                <x-input-error :messages="$errors->get('heure_debut')" />
            </div>
            <div class="lg:col-span-2">
                <x-input-label for="heure_fin" value="Fin" />
                <x-text-input id="heure_fin" name="heure_fin" type="time" x-model="fin" required />
                <x-input-error :messages="$errors->get('heure_fin')" />
            </div>
            <div class="col-span-2 sm:col-span-1 lg:col-span-2">
                <x-input-label for="effectif" value="Effectif" />
                <x-text-input id="effectif" name="effectif" type="number" min="1" :value="$v('effectif', $u->effectif)" required />
                <x-input-error :messages="$errors->get('effectif')" />
            </div>
            <div class="col-span-2 sm:col-span-1 lg:col-span-3">
                <x-input-label for="batiment" value="Bâtiment" />
                <select id="batiment" name="batiment" class="input">
                    <option value="">Tous les bâtiments</option>
                    @foreach ($batiments as $b)
                        <option value="{{ $b }}" @selected($v('batiment') === $b)>Bâtiment {{ $b }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-span-2 lg:col-span-12">
                <div class="flex flex-wrap items-center gap-2 text-xs text-slate-500">
                    <span class="font-semibold uppercase tracking-wide">Durée rapide</span>
                    @foreach ([1 => '1 h', 2 => '2 h', 3 => '3 h', 4 => '4 h'] as $h => $l)
                        <button type="button" @click="duree({{ $h }})" class="rounded-full border border-slate-200 bg-white px-3 py-1 font-semibold text-slate-600 transition hover:border-brand-300 hover:bg-brand-50">{{ $l }}</button>
                    @endforeach
                </div>
            </div>

            <div class="col-span-2 lg:col-span-4">
                <x-input-label for="motif" value="Objet de la réservation" />
                <select id="motif" name="motif" class="input">
                    @foreach (\App\Models\Reservation::MOTIFS as $k => $l)
                        <option value="{{ $k }}" @selected($v('motif', 'cours') === $k)>{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-span-2 lg:col-span-8">
                <span class="label">Équipements souhaités</span>
                <div class="flex flex-wrap gap-2">
                    @foreach ($equipements as $eq)
                        <label class="chip">
                            <input type="checkbox" name="equipements[]" value="{{ $eq }}" @checked(in_array($eq, $v('equipements', [])))>
                            {{ $eq }}
                        </label>
                    @endforeach
                    <label class="chip">
                        <input type="checkbox" name="pmr" value="1" @checked($v('pmr'))>
                        ♿ Accessible PMR
                    </label>
                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-4 border-t border-slate-100 pt-5">
            <p class="hidden text-xs text-slate-400 sm:block">Les salles déjà réservées sur ce créneau ne sont jamais proposées.</p>
            <x-primary-button class="w-full sm:w-auto"><x-icon name="search" class="h-4 w-4" /> Rechercher une salle</x-primary-button>
        </div>
    </form>

    @if ($resultat)
        <section class="mt-10">
            @include('responsable._resultats')
        </section>
    @endif
</x-app-layout>
