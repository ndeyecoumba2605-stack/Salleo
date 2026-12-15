<?php

namespace App\Listeners;

use App\Models\User;
use App\Notifications\NouvelleInscriptionNotification;
use Illuminate\Auth\Events\Verified;
use Illuminate\Support\Facades\Notification;
use Throwable;

// Une fois l'e-mail vérifié, on prévient les personnes qui doivent approuver le compte.
// (Détecté automatiquement par Laravel grâce au type de l'argument de handle.)
class NotifierValidateursInscription
{
    public function handle(Verified $event): void
    {
        $user = $event->user;

        if (! $user instanceof User || ! $user->estEnAttente()) {
            return;
        }

        try {
            Notification::send($user->validateursInscription(), new NouvelleInscriptionNotification($user));
        } catch (Throwable $e) {
            report($e);
        }
    }
}
