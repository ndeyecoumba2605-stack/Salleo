<?php

namespace App\Models;

use App\Notifications\VerifierEmailNotification;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nom_classe', 'effectif', 'departement_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_CHEF = 'chef_departement';
    public const ROLE_RESPONSABLE = 'responsable';

    public const ROLES = [
        self::ROLE_ADMIN => 'Administrateur',
        self::ROLE_CHEF => 'Chef de département',
        self::ROLE_RESPONSABLE => 'Responsable de classe',
    ];

    // Statut d'un compte (hors fillable : seul un validateur peut le modifier)
    public const STATUT_EN_ATTENTE = 'en_attente';
    public const STATUT_APPROUVE = 'approuve';
    public const STATUT_REFUSE = 'refuse';

    public const STATUTS = [
        self::STATUT_APPROUVE => 'Actif',
        self::STATUT_EN_ATTENTE => 'En attente',
        self::STATUT_REFUSE => 'Refusé',
    ];

    protected $attributes = [
        'statut_compte' => self::STATUT_APPROUVE,
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'valide_le' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** E-mail de vérification rédigé en français. */
    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new VerifierEmailNotification);
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isChefDepartement(): bool
    {
        return $this->role === self::ROLE_CHEF;
    }

    public function isResponsable(): bool
    {
        return $this->role === self::ROLE_RESPONSABLE;
    }

    public function estApprouve(): bool
    {
        return $this->statut_compte === self::STATUT_APPROUVE;
    }

    public function estEnAttente(): bool
    {
        return $this->statut_compte === self::STATUT_EN_ATTENTE;
    }

    public function estRefuse(): bool
    {
        return $this->statut_compte === self::STATUT_REFUSE;
    }

    // Peut rechercher et réserver des salles (responsable ou chef)
    public function peutReserver(): bool
    {
        return $this->isResponsable() || $this->isChefDepartement();
    }

    public function libelleRole(): string
    {
        return self::ROLES[$this->role] ?? ($this->role ?: self::ROLES[self::ROLE_RESPONSABLE]);
    }

    public function libelleStatut(): string
    {
        return self::STATUTS[$this->statut_compte] ?? self::STATUTS[self::STATUT_APPROUVE];
    }

    public function initiales(): string
    {
        return collect(preg_split('/\s+/', trim($this->name)))
            ->filter()->take(2)
            ->map(fn ($m) => mb_strtoupper(mb_substr($m, 0, 1)))
            ->implode('');
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    // ---------------------------------------------------------------
    //  Approbation des inscriptions
    //  - un chef de département est approuvé par l'administration ;
    //  - un responsable de classe est approuvé par le chef de son département
    //    (à défaut de chef actif dans ce département : par l'administration).
    //  Seuls les comptes dont l'e-mail est vérifié sont proposés à la validation.
    // ---------------------------------------------------------------

    private static function chefsApprouves(): Builder
    {
        return static::query()
            ->where('role', self::ROLE_CHEF)
            ->where('statut_compte', self::STATUT_APPROUVE)
            ->whereNotNull('departement_id');
    }

    /** Inscriptions que $validateur a le droit d'approuver ou de refuser. */
    public function scopeInscriptionsAValiderPar(Builder $query, User $validateur): Builder
    {
        $query->where('statut_compte', self::STATUT_EN_ATTENTE)
            ->whereNotNull('email_verified_at');

        if ($validateur->isAdmin()) {
            return $query->where(function (Builder $q) {
                $q->where('role', self::ROLE_CHEF)
                    ->orWhere(function (Builder $r) {
                        $r->where('role', self::ROLE_RESPONSABLE)
                            ->where(function (Builder $s) {
                                $s->whereNull('departement_id')
                                    ->orWhereNotIn('departement_id',
                                        self::chefsApprouves()->select('departement_id'));
                            });
                    });
            });
        }

        if ($validateur->isChefDepartement() && $validateur->departement_id) {
            return $query->where('role', self::ROLE_RESPONSABLE)
                ->where('departement_id', $validateur->departement_id);
        }

        return $query->whereRaw('1 = 0');
    }

    /** Personnes à prévenir quand cette inscription attend une décision. */
    public function validateursInscription(): Collection
    {
        if ($this->isResponsable() && $this->departement_id) {
            $chefs = self::chefsApprouves()->where('departement_id', $this->departement_id)->get();
            if ($chefs->isNotEmpty()) {
                return $chefs;
            }
        }

        return static::where('role', self::ROLE_ADMIN)->get();
    }

    /** Qui doit approuver ce compte (pour l'affichage à l'utilisateur). */
    public function libelleValidateur(): string
    {
        if ($this->isResponsable() && $this->departement_id
            && self::chefsApprouves()->where('departement_id', $this->departement_id)->exists()) {
            return 'le chef du département '.$this->departement?->nom;
        }

        return "l'administration";
    }
}
