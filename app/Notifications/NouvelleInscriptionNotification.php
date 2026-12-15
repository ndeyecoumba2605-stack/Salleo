<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Envoyée à l'administration (chef de département) ou au chef de département
// (responsable de classe) quand une inscription attend son approbation.
class NouvelleInscriptionNotification extends Notification
{
    public function __construct(public User $candidat) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $c = $this->candidat->loadMissing('departement');
        $route = $notifiable->isAdmin() ? 'admin.inscriptions' : 'chef.inscriptions';

        $mail = (new MailMessage)
            ->subject('SALLEO - Nouvelle inscription à approuver')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("{$c->name} ({$c->email}) demande un compte « {$c->libelleRole()} ».");

        if ($c->departement) {
            $mail->line('Département : '.$c->departement->nom);
        }
        if ($c->nom_classe) {
            $mail->line('Classe : '.$c->nom_classe.' - Effectif : '.$c->effectif);
        }

        return $mail
            ->line('Son adresse e-mail est vérifiée.')
            ->action("Traiter l'inscription", route($route))
            ->salutation("L'équipe SALLEO");
    }
}
