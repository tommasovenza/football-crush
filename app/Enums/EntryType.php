<?php

namespace App\Enums;

enum EntryType: string
{
    case Win = 'win';    // schedina per vincere: classifica principale
    case Lose = 'lose';  // schedina per perdere: maglia nera
}
