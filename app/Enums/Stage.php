<?php

namespace App\Enums;

enum Stage: string
{
    case Group = 'group';
    case RoundOf16 = 'r16';
    case QuarterFinal = 'qf';
    case SemiFinal = 'sf';
    case ThirdPlace = 'third';
    case Final = 'final';

    public function isKnockout(): bool
    {
        return $this !== self::Group;
    }

    /** Moltiplicatore dei punti partita (regolamento: tabellone, punto 2). */
    public function multiplier(): int
    {
        return match ($this) {
            self::Group, self::RoundOf16 => 1,
            self::QuarterFinal => 2,
            self::SemiFinal => 3,
            self::ThirdPlace, self::Final => 4,
        };
    }
}
