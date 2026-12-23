<?php

namespace App\Enums;

/** A che punto è una partita del tabellone di una schedina. */
enum BracketStatus: string
{
    case Waiting = 'waiting'; // manca almeno una squadra: dipende da una partita precedente
    case Empty = 'empty';     // squadre note, pronostico da fare
    case Stale = 'stale';     // da ricontrollare: il pronostico salvato era per altre squadre
    case Done = 'done';       // pronostico valido
}
