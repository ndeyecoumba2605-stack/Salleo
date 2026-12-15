<?php

return [
    // Une réservation ne peut être annulée que X heures avant son début
    'delai_annulation_heures' => env('SALLEO_DELAI_ANNULATION', 24),

    // Plage horaire d'ouverture (utilisée pour les statistiques)
    'heure_ouverture' => '08:00',
    'heure_fermeture' => '19:00',

    // Phase de test sans vrai e-mail : affiche le lien de vérification directement
    // sur la page « Vérifiez votre e-mail ». Ignoré en production, même si activé.
    'mode_test' => env('SALLEO_MODE_TEST', false),
];
