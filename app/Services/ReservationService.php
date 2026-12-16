<?php

namespace App\Services;

use App\Exceptions\AnnulationRefuseeException;
use App\Exceptions\SalleIndisponibleException;
use App\Models\Reservation;
use App\Models\Salle;
use App\Models\User;
use App\Notifications\NouvelleDemandeNotification;
use App\Notifications\ReservationNotification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Throwable;

class ReservationService
{
    private function notifier(Reservation $reservation, string $type): void
    {
        try {
            $reservation->user->notify(
                new ReservationNotification($reservation, $type)
            );
        } catch (Throwable $e) {
            // Un e-mail qui échoue ne doit jamais annuler une réservation
            report($e);
        }
    }

    /**
     * Personnes à prévenir quand une demande attend une validation :
     * le(s) chef(s) du département propriétaire de la salle, à défaut
     * l'administration.
     */
    public function validateursDe(Reservation $reservation): Collection
    {
        $reservation->loadMissing('salle');

        $chefs = collect();
        if ($reservation->salle->departement_id) {
            $chefs = User::where('role', User::ROLE_CHEF)
                ->where('statut_compte', User::STATUT_APPROUVE)
                ->where('departement_id', $reservation->salle->departement_id)
                ->get();
        }

        return $chefs->isNotEmpty()
            ? $chefs
            : User::where('role', User::ROLE_ADMIN)->get();
    }

    private function prevenirValidateurs(Reservation $reservation): void
    {
        try {
            Notification::send(
                $this->validateursDe($reservation),
                new NouvelleDemandeNotification($reservation)
            );
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function reserver(User $user, array $data): Reservation
    {
        $debut = Carbon::parse($data['heure_debut'])->format('H:i:s');
        $fin = Carbon::parse($data['heure_fin'])->format('H:i:s');

        $reservation = DB::transaction(function () use ($user, $data, $debut, $fin) {
            // Verrou : une seule réservation à la fois pour cette salle
            $salle = Salle::active()
                ->whereKey($data['salle_id'])
                ->lockForUpdate()
                ->first();

            if (! $salle) {
                throw new SalleIndisponibleException(
                    "Cette salle n'est plus disponible."
                );
            }

            if ($salle->capacite < $data['effectif']) {
                throw new SalleIndisponibleException(
                    "La capacité de la salle est insuffisante pour cet effectif."
                );
            }

            if (! $salle->estDisponible($data['date'], $debut, $fin)) {
                throw new SalleIndisponibleException();
            }

            // Le chef de département n'a pas besoin de validation :
            // il valide lui-même les demandes de son département.
            $aValider = $salle->validation_requise && ! $user->isChefDepartement();

            return Reservation::create([
                'user_id' => $user->id,
                'salle_id' => $salle->id,
                'date' => $data['date'],
                'heure_debut' => $debut,
                'heure_fin' => $fin,
                'effectif' => $data['effectif'],
                'motif' => $data['motif'] ?? 'cours',
                'statut' => $aValider
                    ? Reservation::EN_ATTENTE
                    : Reservation::CONFIRMEE,
            ]);
        });

        if ($reservation->statut === Reservation::CONFIRMEE) {
            $this->notifier($reservation, 'confirmee');
        } else {
            $this->prevenirValidateurs($reservation);
        }

        return $reservation;
    }

    /**
     * Annulation.
     * - Par le propriétaire : le délai d'annulation doit être respecté.
     * - Par un gestionnaire (chef de département / admin) : pas de délai,
     *   le propriétaire est prévenu.
     */
    public function annuler(Reservation $reservation, ?User $par = null): void
    {
        $parGestionnaire = $par && $par->id !== $reservation->user_id;

        if ($parGestionnaire) {
            if (! in_array($reservation->statut, Reservation::STATUTS_BLOQUANTS)) {
                throw new AnnulationRefuseeException(
                    "Cette réservation n'est plus active."
                );
            }
        } elseif (! $reservation->peutEtreAnnulee()) {
            throw new AnnulationRefuseeException();
        }

        // Le statut « annulee » ne bloque plus la salle : le créneau est libéré
        $reservation->update([
            'statut' => Reservation::ANNULEE,
            'traitee_par' => $parGestionnaire ? $par->id : null,
            'traitee_le' => $parGestionnaire ? now() : null,
        ]);

        $this->notifier($reservation, $parGestionnaire ? 'annulee_gestion' : 'annulee');
    }

    public function confirmer(Reservation $reservation, ?User $par = null): void
    {
        $reservation->update([
            'statut' => Reservation::CONFIRMEE,
            'traitee_par' => $par?->id,
            'traitee_le' => now(),
        ]);

        $this->notifier($reservation, 'confirmee');
    }

    public function refuser(Reservation $reservation, ?User $par = null,
        ?string $motif = null): void
    {
        $reservation->update([
            'statut' => Reservation::REFUSEE,
            'motif_refus' => $motif,
            'traitee_par' => $par?->id,
            'traitee_le' => now(),
        ]);

        $this->notifier($reservation, 'refusee');
    }
}
