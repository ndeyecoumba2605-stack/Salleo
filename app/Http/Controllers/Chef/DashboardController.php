<?php

namespace App\Http\Controllers\Chef;

use App\Models\Reservation;
use App\Models\Salle;
use App\Services\StatistiqueService;
use Illuminate\Http\Request;

class DashboardController extends ChefController
{
    public function index(Request $request, StatistiqueService $stats)
    {
        $dep = $this->departement();
        $user = $request->user();
        $date = $request->query('date', now()->toDateString());

        $salles = Salle::active()->where('departement_id', $dep->id)
            ->with(['reservations' => fn ($q) => $q
                ->whereDate('date', $date)
                ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->with('user')->orderBy('heure_debut')])
            ->orderBy('batiment')->orderBy('numero')->get();

        $prochaines = Reservation::duDepartement($dep->id)
            ->with(['salle', 'user'])
            ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date')->orderBy('heure_debut')->limit(6)->get();

        return view('chef.dashboard', [
            'departement' => $dep,
            'date' => $date,
            'salles' => $salles,
            'prochaines' => $prochaines,
            'aValider' => Reservation::aValiderPar($user)->count(),
            'aVenir' => Reservation::duDepartement($dep->id)
                ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->where('date', '>=', now()->toDateString())->count(),
            'nbClasses' => $dep->responsables()->count(),
            'taux' => $stats->calculer(
                now()->subDays(30)->toDateString(), now()->toDateString(), $dep
            )['taux'],
        ]);
    }
}
