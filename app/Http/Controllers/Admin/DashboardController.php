<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->query('date', now()->toDateString());
        $batiment = $request->query('batiment');

        $salles = Salle::active()
            ->when($batiment, fn ($q) => $q->where('batiment', $batiment))
            ->with(['reservations' => fn ($q) => $q
                ->whereDate('date', $date)
                ->whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->with('user')
                ->orderBy('heure_debut')])
            ->orderBy('batiment')->orderBy('numero')
            ->get();

        return view('admin.dashboard', [
            'date' => $date,
            'batiment' => $batiment,
            'batiments' => Salle::active()->distinct()->orderBy('batiment')->pluck('batiment'),
            'salles' => $salles,
            'enAttente' => Reservation::aValiderPar($request->user())->count(),
            'aVenir' => Reservation::whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->where('date', '>=', now()->toDateString())->count(),
            'aujourdhui' => Reservation::whereIn('statut', Reservation::STATUTS_BLOQUANTS)
                ->whereDate('date', now()->toDateString())->count(),
            'nbUtilisateurs' => \App\Models\User::count(),
        ]);
    }
}
