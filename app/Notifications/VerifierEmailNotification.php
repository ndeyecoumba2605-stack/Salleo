<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;

// E-mail de vérification d'adresse, en français
class VerifierEmailNotification extends VerifyEmail
{
    protected function buildMailMessage($url)
    {
        return (new MailMessage)
            ->subject('SALLEO - Confirmez votre adresse e-mail')
            ->greeting('Bonjour,')
            ->line('Merci de vous être inscrit(e) sur SALLEO. Confirmez votre adresse e-mail pour poursuivre votre inscription.')
            ->action('Confirmer mon adresse e-mail', $url)
            ->line('Une fois votre e-mail confirmé, votre compte sera soumis à approbation. Vous serez prévenu(e) par e-mail de la décision.')
            ->line("Si vous n'êtes pas à l'origine de cette inscription, ignorez simplement ce message.")
            ->salutation("L'équipe SALLEO");
    }
}
