<?php

return [
    // Tornei in cui si possono creare schedine (slug). Per ora solo il torneo di prova.
    'open_tournaments' => ['europei-2024'],

    // Solo per sviluppo: permette di creare schedine anche dopo la scadenza del torneo.
    'ignore_deadline' => (bool) env('FOOTBALL_IGNORE_DEADLINE', false),
];
