<?php

return [
    // Tarifs en FCFA, modifiables sans toucher au code (variables d'environnement).
    'prix' => [
        'mensuel' => (int) env('PRIX_MENSUEL', 2000),
        'annuel' => (int) env('PRIX_ANNUEL', 20000),
    ],

    'essai_jours' => (int) env('ESSAI_JOURS', 14),

    // E-mails des propriétaires de la plateforme (séparés par des virgules) : accès à /admin.
    'superadmins' => array_filter(array_map('trim', explode(',', (string) env('SUPERADMIN_EMAILS', '')))),
];
