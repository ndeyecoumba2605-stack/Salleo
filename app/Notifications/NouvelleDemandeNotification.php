<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Envoyée au chef de département (ou à l'admin) quand une demande attend sa validation
class NouvelleDemandeNotification extends Notification
{
    public function __construct(public Reservation $reservation) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $r = $this->reservation->loadMissing(['salle', 'user']);
        $route = $notifiable->isChefDepartement() ? 'chef.demandes' : 'admin.demandes';

        return (new MailMessage)
            ->subject('SALLEO - Nouvelle demande à valider')
            ->greeting("Bonjour {$notifiable->name},")
            ->line("{$r->user->name} ({$r->user->nom_classe}) demande la salle {$r->salle->nom_complet}.")
            ->line('Date : '.$r->date->format('d/m/Y'))
            ->line('Horaire : '.substr($r->heure_debut, 0, 5).' - '.substr($r->heure_fin, 0, 5))
            ->line('Effectif : '.$r->effectif.' - Objet : '.$r->libelleMotif())
            ->action('Traiter la demande', route($route))
            ->salutation("L'équipe SALLEO");
    }
}
