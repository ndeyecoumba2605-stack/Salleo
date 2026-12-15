<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Departement extends Model
{
    protected $fillable = ['nom', 'code'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function salles(): HasMany
    {
        return $this->hasMany(Salle::class);
    }

    public function chefs(): HasMany
    {
        return $this->users()->where('role', User::ROLE_CHEF)
            ->where('statut_compte', User::STATUT_APPROUVE);
    }

    public function responsables(): HasMany
    {
        return $this->users()->where('role', User::ROLE_RESPONSABLE)
            ->where('statut_compte', User::STATUT_APPROUVE);
    }
}
