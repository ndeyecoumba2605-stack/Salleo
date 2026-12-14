<form method="POST" action="{{ route('responsable.reservations.store') }}" x-data="{ envoi: false }" @submit="envoi = true">
    @csrf
    <input type="hidden" name="salle_id" value="{{ $salle->id }}">
    <input type="hidden" name="date" value="{{ $criteres['date'] ?? request('date') }}">
    <input type="hidden" name="heure_debut" value="{{ $debut }}">
    <input type="hidden" name="heure_fin" value="{{ $fin }}">
    <input type="hidden" name="effectif" value="{{ $criteres['effectif'] ?? request('effectif') }}">
    <input type="hidden" name="motif" value="{{ $criteres['motif'] ?? request('motif', 'cours') }}">
    <button class="btn-primary w-full sm:w-auto" :disabled="envoi">
        <span x-text="envoi ? 'Réservation…' : 'Réserver'">Réserver</span>
    </button>
</form>
