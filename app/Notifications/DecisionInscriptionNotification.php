<?php

namespace App\Notifications;

use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

// Envoyée à la personne inscrite : compte approuvé ou refusé
class DecisionInscriptionNotification extends Notification
{
    public function __construct(public bool $approuve, public ?string $motif = null) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $mail = (new MailMessage)->greeting("Bonjour {$notifiable->name},");

        if ($this->approuve) {
            return $mail
                ->subject('SALLEO - Votre compte est approuvé')
                ->line('Votre inscription a été approuvée. Vous pouvez maintenant vous connecter à SALLEO.')
                ->action('Me connecter', route('login'))
                ->salutation("L'équipe SALLEO");
        }

        $mail->subject('SALLEO - Votre inscription a été refusée')
            ->line("Votre demande d'inscription a été refusée.");

        if ($this->motif) {
            $mail->line('Motif : '.$this->motif);
        }

        return $mail
            ->line("Pour toute question, rapprochez-vous de l'administration.")
            ->salutation("L'équipe SALLEO");
    }
}
