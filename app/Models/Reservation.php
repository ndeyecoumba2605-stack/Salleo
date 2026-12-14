<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Reservation extends Model
{
    public const EN_ATTENTE = 'en_attente';
    public const CONFIRMEE = 'confirmee';
    public const REFUSEE = 'refusee';
    public const ANNULEE = 'annulee';
    public const HONOREE = 'honoree';
    public const EXPIREE = 'expiree';

    // Statuts qui bloquent la salle sur le créneau
    public const STATUTS_BLOQUANTS = [self::EN_ATTENTE, self::CONFIRMEE];

    public const MOTIFS = [
        'cours' => 'Séance de cours',
        'reunion' => 'Réunion de groupe',
        'revision' => 'Révisions',
        'association' => 'Activité associative',
        'autre' => 'Autre',
    ];

    protected $fillable = [
        'user_id', 'salle_id', 'date', 'heure_debut', 'heure_fin',
        'effectif', 'motif', 'statut', 'motif_refus', 'traitee_par', 'traitee_le',
    ];

    protected function casts(): array
    {
        return ['date' => 'date:Y-m-d', 'traitee_le' => 'datetime'];
    }

    public function traiteePar(): BelongsTo
    {
        return $this->belongsTo(User::class, 'traitee_par');
    }

    public function libelleMotif(): string
    {
        return self::MOTIFS[$this->motif] ?? ucfirst((string) $this->motif);
    }

    /**
     * Réservations que l'utilisateur a le droit de superviser :
     * - administrateur : toutes ;
     * - chef de département : celles de ses responsables de classe
     *   et celles qui portent sur les salles de son département.
     */
    public function scopeVisiblesPar(Builder $query, User $user): Builder
    {
        if ($user->isAdmin()) {
            return $query;
        }
        if (! $user->isChefDepartement() || ! $user->departement_id) {
            return $query->whereRaw('1 = 0');
        }

        return $query->duDepartement($user->departement_id);
    }

    // Réservations de ses classes OU sur ses salles
    public function scopeDuDepartement(Builder $query, int $departementId): Builder
    {
        return $query->where(fn ($q) => $q
            ->whereHas('user', fn ($u) => $u->where('departement_id', $departementId))
            ->orWhereHas('salle', fn ($s) => $s->where('departement_id', $departementId)));
    }

    /**
     * Demandes en attente qu'un utilisateur peut valider.
     * Règle : le propriétaire de la salle décide. Le chef de département
     * valide donc les demandes portant sur les salles de son département ;
     * l'administration valide tout (salles communes comprises).
     */
    public function scopeAValiderPar(Builder $query, User $user): Builder
    {
        $query->where('statut', self::EN_ATTENTE);

        if ($user->isAdmin()) {
            return $query;
        }
        if (! $user->isChefDepartement() || ! $user->departement_id) {
            return $query->whereRaw('1 = 0');
        }

        return $query->whereHas('salle',
            fn ($s) => $s->where('departement_id', $user->departement_id));
    }

    public function peutEtreValideePar(User $user): bool
    {
        return $this->statut === self::EN_ATTENTE
            && self::query()->aValiderPar($user)->whereKey($this->id)->exists();
    }

    public function dureeMinutes(): int
    {
        return (int) Carbon::parse($this->heure_debut)
            ->diffInMinutes(Carbon::parse($this->heure_fin));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function salle(): BelongsTo
    {
        return $this->belongsTo(Salle::class);
    }

    // Réservations qui chevauchent le créneau [debut, fin[
    public function scopeOccupant(Builder $query, string $date,
        string $debut, string $fin): Builder
    {
        return $query->whereDate('date', $date)
            ->whereIn('statut', self::STATUTS_BLOQUANTS)
            ->where('heure_debut', '<', $fin)
            ->where('heure_fin', '>', $debut);
    }

    public function debutComplet(): Carbon
    {
        return Carbon::parse($this->date->toDateString().' '.$this->heure_debut);
    }

    // Annulable seulement si le délai autorisé est respecté
    public function peutEtreAnnulee(): bool
    {
        $delai = (int) config('salleo.delai_annulation_heures');

        return in_array($this->statut, self::STATUTS_BLOQUANTS)
            && now()->addHours($delai)->lte($this->debutComplet());
    }

    public function libelleStatut(): string
    {
        return match ($this->statut) {
            self::EN_ATTENTE => 'En attente de validation',
            self::CONFIRMEE => 'Confirmée',
            self::REFUSEE => 'Refusée',
            self::ANNULEE => 'Annulée',
            self::HONOREE => 'Honorée',
            self::EXPIREE => 'Expirée',
            default => $this->statut,
        };
    }
}