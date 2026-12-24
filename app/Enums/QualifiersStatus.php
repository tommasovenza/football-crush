<?php

namespace App\Enums;

/** A che punto sono le squadre reali del primo turno del tabellone. */
enum QualifiersStatus: string
{
    case Waiting = 'waiting';     // gironi non finiti
    case Ready = 'ready';         // gironi finiti, squadre da confermare
    case Confirmed = 'confirmed'; // confermate dall'admin
    case Changed = 'changed';     // confermate, ma poi un girone è cambiato: da ricontrollare
}
