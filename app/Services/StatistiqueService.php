<?php

namespace App\Services;

use App\Models\Departement;
use App\Models\Reservation;
use App\Models\Salle;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StatistiqueService
{
    /**
     * Indicateurs d'usage sur une période, pour toute l'université
     * ou pour un seul département.
     */
    public function calculer(string $du, string $au, ?Departement $dep = null): array
    {
        $statuts = [Reservation::CONFIRMEE, Reservation::HONOREE];

        $sallesScope = fn () => Salle::query()
            ->when($dep, fn ($q) => $q->where('departement_id', $dep->id));

        // Réservations effectives sur les salles concernées (pour l'occupation)
        $surSalles = fn () => Reservation::whereBetween('date', [$du, $au])
            ->whereIn('statut', $statuts)
            ->when($dep, fn ($q) => $q->whereHas('salle',
                fn ($s) => $s->where('departement_id', $dep->id)));

        // Réservations effectives de la population concernée (classes + salles)
        $duPerimetre = fn () => Reservation::whereBetween('date', [$du, $au])
            ->whereIn('statut', $statuts)
            ->when($dep, fn ($q) => $q->duDepartement($dep->id));

        // Taux d'occupation = minutes réservées / minutes disponibles
        $minutesReservees = $surSalles()->get(['heure_debut', 'heure_fin'])->sum(
            fn ($r) => Carbon::parse($r->heure_debut)
                ->diffInMinutes(Carbon::parse($r->heure_fin))
        );
        $jours = Carbon::parse($du)->diffInDays(Carbon::parse($au)) + 1;
        $minutesOuverture = Carbon::parse(config('salleo.heure_ouverture'))
            ->diffInMinutes(Carbon::parse(config('salleo.heure_fermeture')));
        $nbSalles = $sallesScope()->active()->count();
        $minutesDisponibles = $nbSalles * $jours * $minutesOuverture;

        $taux = $minutesDisponibles > 0
            ? round($minutesReservees / $minutesDisponibles * 100, 1)
            : 0;

        $topSalles = $sallesScope()
            ->withCount(['reservations as total' => fn ($q) => $q
                ->whereBetween('date', [$du, $au])
                ->whereIn('statut', $statuts)])
            ->orderByDesc('total')->limit(5)->get();

        $topCreneaux = $surSalles()
            ->select('heure_debut', DB::raw('count(*) as total'))
            ->groupBy('heure_debut')
            ->orderByDesc('total')->limit(5)->get();

        $topClasses = $duPerimetre()->with('user')->get()
            ->groupBy('user_id')
            ->map(fn (Collection $rs) => (object) [
                'classe' => $rs->first()->user?->nom_classe ?: $rs->first()->user?->name,
                'total' => $rs->count(),
                'heures' => round($rs->sum(fn ($r) => $r->dureeMinutes()) / 60, 1),
            ])
            ->sortByDesc('total')->take(5)->values();

        $parMotif = $duPerimetre()->get(['motif'])
            ->countBy('motif')->sortDesc();

        // Répartition de toutes les demandes de la période, tous statuts confondus
        $parStatut = Reservation::whereBetween('date', [$du, $au])
            ->when($dep, fn ($q) => $q->duDepartement($dep->id))
            ->get(['statut'])->countBy('statut');

        return [
            'taux' => $taux,
            'nbSalles' => $nbSalles,
            'heuresReservees' => round($minutesReservees / 60, 1),
            'totalReservations' => $duPerimetre()->count(),
            'topSalles' => $topSalles,
            'topCreneaux' => $topCreneaux,
            'topClasses' => $topClasses,
            'parMotif' => $parMotif,
            'parStatut' => $parStatut,
        ];
    }
}
