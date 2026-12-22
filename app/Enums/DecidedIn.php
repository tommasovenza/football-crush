<?php

namespace App\Enums;

/** Come finisce una partita a eliminazione diretta. */
enum DecidedIn: string
{
    case Regular = 'regular';      // nei 90'
    case ExtraTime = 'extra_time'; // ai supplementari
    case Penalties = 'penalties';  // ai rigori
}
