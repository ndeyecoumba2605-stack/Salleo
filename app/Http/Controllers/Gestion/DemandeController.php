<?php

namespace App\Http\Controllers\Gestion;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\Request;

// Validation des demandes : partagée entre le chef de département
// (salles de son département) et l'administration (tout).
class DemandeController extends Controller
{
    public function index(Request $request)
    {
        $demandes = Reservation::aValiderPar($request->user())
            ->with(['salle.departement', 'user.departement'])
            ->orderBy('date')->orderBy('heure_debut')
            ->get();

        return view('gestion.demandes', [
            'demandes' => $demandes,
            'prefixe' => $request->user()->isAdmin() ? 'admin' : 'chef',
        ]);
    }

    public function approuver(Request $request, Reservation $reservation,
        ReservationService $service)
    {
        abort_unless($reservation->peutEtreValideePar($request->user()), 403);

        $service->confirmer($reservation, $request->user());

        return back()->with('status', 'Demande approuvée.');
    }

    public function refuser(Request $request, Reservation $reservation,
        ReservationService $service)
    {
        abort_unless($reservation->peutEtreValideePar($request->user()), 403);

        $data = $request->validate(['motif_refus' => ['nullable', 'string', 'max:300']]);
        $service->refuser($reservation, $request->user(), $data['motif_refus'] ?? null);

        return back()->with('status', 'Demande refusée.');
    }
}
