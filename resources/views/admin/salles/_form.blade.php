@php $coches = old('equipements', $salle->equipements ?? []); @endphp

<div class="grid gap-5 sm:grid-cols-6">
    <div class="sm:col-span-2">
        <x-input-label for="batiment" value="Bâtiment" />
        <x-text-input id="batiment" name="batiment" :value="old('batiment', $salle->batiment)" required placeholder="A" />
        <x-input-error :messages="$errors->get('batiment')" />
    </div>
    <div class="sm:col-span-2">
        <x-input-label for="numero" value="Numéro / nom" />
        <x-text-input id="numero" name="numero" :value="old('numero', $salle->numero)" required placeholder="101" />
        <x-input-error :messages="$errors->get('numero')" />
    </div>
    <div class="sm:col-span-2">
        <x-input-label for="capacite" value="Capacité (places)" />
        <x-text-input id="capacite" name="capacite" type="number" min="1" :value="old('capacite', $salle->capacite)" required />
        <x-input-error :messages="$errors->get('capacite')" />
    </div>

    <div class="sm:col-span-3">
        <x-input-label for="type" value="Type de salle" />
        <select id="type" name="type" class="input" required>
            @foreach (\App\Models\Salle::TYPES as $k => $l)
                <option value="{{ $k }}" @selected(old('type', $salle->type) === $k)>{{ $l }}</option>
            @endforeach
        </select>
        <x-input-error :messages="$errors->get('type')" />
    </div>
    <div class="sm:col-span-3">
        <x-input-label for="etage" value="Étage (0 = rez-de-chaussée)" />
        <x-text-input id="etage" name="etage" type="number" :value="old('etage', $salle->etage ?? 0)" required />
        <x-input-error :messages="$errors->get('etage')" />
    </div>

    <div class="sm:col-span-6">
        <x-input-label for="departement_id" value="Département propriétaire" />
        <select id="departement_id" name="departement_id" class="input">
            <option value="">Salle commune (gérée par l'administration)</option>
            @foreach ($departements as $d)
                <option value="{{ $d->id }}" @selected(old('departement_id', $salle->departement_id) == $d->id)>{{ $d->nom }}</option>
            @endforeach
        </select>
        <p class="hint">Le chef du département valide les demandes de réservation sur ses salles.</p>
        <x-input-error :messages="$errors->get('departement_id')" />
    </div>

    <div class="sm:col-span-6">
        <span class="label">Équipements</span>
        <div class="flex flex-wrap gap-2">
            @foreach (\App\Models\Salle::EQUIPEMENTS as $nom)
                <label class="chip"><input type="checkbox" name="equipements[]" value="{{ $nom }}" @checked(in_array($nom, $coches, true))>{{ $nom }}</label>
            @endforeach
        </div>
        <x-input-error :messages="$errors->get('equipements.*')" />
    </div>

    <div class="space-y-3 rounded-2xl bg-slate-50 p-4 sm:col-span-6">
        @foreach ([
            ['active', 'Salle active', 'Une salle désactivée n\'apparaît plus dans les recherches.', old('active', $salle->active ?? true)],
            ['validation_requise', 'Réservation soumise à validation', 'Les demandes doivent être approuvées avant confirmation.', old('validation_requise', $salle->validation_requise)],
            ['accessible_pmr', 'Accessible aux personnes à mobilité réduite', null, old('accessible_pmr', $salle->accessible_pmr)],
        ] as [$n, $l, $h, $val])
            <label class="flex items-start gap-3">
                <input type="checkbox" name="{{ $n }}" value="1" @checked($val) class="mt-1 rounded border-slate-300 text-brand-600 focus:ring-accent-500">
                <span><span class="block text-sm font-semibold text-navy-800">{{ $l }}</span>@if ($h)<span class="text-xs text-slate-500">{{ $h }}</span>@endif</span>
            </label>
        @endforeach
        <x-input-error :messages="$errors->get('active')" />
    </div>
</div>

<div class="mt-8 flex justify-end gap-2 border-t border-slate-100 pt-5">
    <a href="{{ route('admin.salles.index') }}" class="btn-secondary">Annuler</a>
    <x-primary-button>Enregistrer</x-primary-button>
</div>
