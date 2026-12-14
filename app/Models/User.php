<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'nom_classe', 'effectif', 'departement_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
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

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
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

    // Peut rechercher et réserver des salles (responsable ou chef)
    public function peutReserver(): bool
    {
        return $this->isResponsable() || $this->isChefDepartement();
    }

    public function libelleRole(): string
    {
        return self::ROLES[$this->role] ?? ($this->role ?: self::ROLES[self::ROLE_RESPONSABLE]);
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
}
