<?php

namespace App\Enums;

/** I turni del tabellone come si compilano: le due finali stanno insieme. Il valore è usato nell'indirizzo. */
enum BracketRound: string
{
    case RoundOf16 = 'ottavi';
    case QuarterFinals = 'quarti';
    case SemiFinals = 'semifinali';
    case Finals = 'finali';

    /** Nome breve, per i pulsanti da telefono. */
    public function label(): string
    {
        return match ($this) {
            self::RoundOf16 => 'Ottavi',
            self::QuarterFinals => 'Quarti',
            self::SemiFinals => 'Semifinali',
            self::Finals => 'Finali',
        };
    }

    /** Il turno che contiene una fase a eliminazione diretta. */
    public static function fromStage(Stage $stage): self
    {
        return collect(self::cases())->firstOrFail(fn (self $round) => in_array($stage, $round->stages(), true));
    }

    /** @return array<int, Stage> */
    public function stages(): array
    {
        return match ($this) {
            self::RoundOf16 => [Stage::RoundOf16],
            self::QuarterFinals => [Stage::QuarterFinal],
            self::SemiFinals => [Stage::SemiFinal],
            self::Finals => [Stage::ThirdPlace, Stage::Final],
        };
    }
}
