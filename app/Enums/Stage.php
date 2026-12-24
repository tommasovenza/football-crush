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

    /** Nome del turno in italiano. */
    public function label(): string
    {
        return match ($this) {
            self::Group => 'Fase a gironi',
            self::RoundOf16 => 'Ottavi di finale',
            self::QuarterFinal => 'Quarti di finale',
            self::SemiFinal => 'Semifinali',
            self::ThirdPlace => 'Finale 3° posto',
            self::Final => 'Finale',
        };
    }

    /** Le due finali: chi vince non passa a un altro turno. */
    public function isFinal(): bool
    {
        return in_array($this, [self::ThirdPlace, self::Final], true);
    }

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

    /** Punti per ogni squadra arrivata davvero a questo turno (regolamento: tabellone, punto 1). */
    public function arrivalPoints(): int
    {
        return match ($this) {
            self::Group => 0,
            self::RoundOf16 => 9,
            self::QuarterFinal => 18,
            self::SemiFinal => 27,
            self::ThirdPlace, self::Final => 36,
        };
    }
}
