<?php

namespace App\Http\Controllers\Chef;

use App\Models\Reservation;
use Illuminate\Http\Request;

// Les classes (responsables de classe) rattachées au département
class ClasseController extends ChefController
{
    public function index(Request $request)
    {
        $dep = $this->departement();

        $classes = $dep->responsables()
            ->withCount([
                'reservations as a_venir' => fn ($q) => $q
                    ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                    ->where('date', '>=', now()->toDateString()),
                'reservations as total' => fn ($q) => $q
                    ->whereIn('statut', [Reservation::CONFIRMEE, Reservation::HONOREE]),
            ])
            ->when($request->query('q'), fn ($q, $t) => $q->where(fn ($w) => $w
                ->where('name', 'like', "%{$t}%")
                ->orWhere('nom_classe', 'like', "%{$t}%")))
            ->orderBy('nom_classe')->get();

        return view('chef.classes', ['departement' => $dep, 'classes' => $classes]);
    }
}
