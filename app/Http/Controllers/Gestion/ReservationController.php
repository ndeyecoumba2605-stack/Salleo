<?php

namespace App\Http\Controllers\Gestion;

use App\Exceptions\AnnulationRefuseeException;
use App\Http\Controllers\Controller;
use App\Models\Reservation;
use App\Models\Salle;
use App\Services\ReservationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

// Supervision des réservations : admin (toutes) ou chef (son département)
class ReservationController extends Controller
{
    private function requete(Request $request): Builder
    {
        return Reservation::visiblesPar($request->user())
            ->with(['salle', 'user'])
            ->when($request->query('statut'), fn ($q, $s) => $q->where('statut', $s))
            ->when($request->query('salle'), fn ($q, $s) => $q->where('salle_id', $s))
            ->when($request->query('du'), fn ($q, $d) => $q->where('date', '>=', $d))
            ->when($request->query('au'), fn ($q, $d) => $q->where('date', '<=', $d))
            ->when($request->query('q'), fn ($q, $t) => $q->whereHas('user', fn ($u) => $u
                ->where('name', 'like', "%{$t}%")
                ->orWhere('nom_classe', 'like', "%{$t}%")))
            ->orderByDesc('date')->orderByDesc('heure_debut');
    }

    public function index(Request $request)
    {
        $user = $request->user();

        return view('gestion.reservations', [
            'reservations' => $this->requete($request)->paginate(15)->withQueryString(),
            'salles' => Salle::when(! $user->isAdmin(),
                fn ($q) => $q->where('departement_id', $user->departement_id))
                ->orderBy('batiment')->orderBy('numero')->get(),
            'prefixe' => $user->isAdmin() ? 'admin' : 'chef',
        ]);
    }

    public function exporter(Request $request): StreamedResponse
    {
        $lignes = $this->requete($request)->get();
        $nom = 'reservations-salleo-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function () use ($lignes) {
            $f = fopen('php://output', 'w');
            fwrite($f, "\xEF\xBB\xBF"); // BOM : Excel lit correctement les accents
            fputcsv($f, ['Date', 'Début', 'Fin', 'Salle', 'Classe', 'Responsable',
                'Effectif', 'Objet', 'Statut'], ';');
            foreach ($lignes as $r) {
                fputcsv($f, [
                    $r->date->format('d/m/Y'),
                    substr($r->heure_debut, 0, 5),
                    substr($r->heure_fin, 0, 5),
                    $r->salle->nom_complet,
                    $r->user->nom_classe,
                    $r->user->name,
                    $r->effectif,
                    $r->libelleMotif(),
                    $r->libelleStatut(),
                ], ';');
            }
            fclose($f);
        }, $nom, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function annuler(Request $request, Reservation $reservation,
        ReservationService $service)
    {
        abort_unless(
            Reservation::visiblesPar($request->user())->whereKey($reservation->id)->exists(),
            403
        );

        try {
            $service->annuler($reservation, $request->user());
        } catch (AnnulationRefuseeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('status', 'Réservation annulée : le responsable a été prévenu.');
    }
}
