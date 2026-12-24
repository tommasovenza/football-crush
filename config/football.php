<?php

return [
    // Tornei in cui si possono creare schedine (slug). Per ora solo il torneo di prova.
    'open_tournaments' => ['europei-2024'],

    // Solo per sviluppo: permette di creare schedine e compilare pronostici anche
    // dopo la scadenza del torneo. Vale solo con APP_ENV=local.
    'ignore_deadline' => env('APP_ENV') === 'local' && (bool) env('FOOTBALL_IGNORE_DEADLINE', false),

    // Contatto pubblico nella pagina /privacy.
    'privacy_email' => env('PRIVACY_EMAIL'),
];
