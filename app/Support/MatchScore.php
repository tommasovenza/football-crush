<?php

namespace App\Support;

use App\Enums\DecidedIn;
use App\Enums\Stage;

/**
 * Punti di un pronostico su una partita giocata, secondo docs/regolamento.md.
 *
 * Confronta solo i risultati (al 120', rigori esclusi), con i gol nello stesso
 * ordine di squadre. Nel tabellone va usata solo se la sfida è la stessa della
 * realtà: questo controllo spetta a chi la chiama.
 */
class MatchScore
{
    public const OUTCOME = 18;
    public const TEAM_GOALS = 3;         // per ciascuna squadra
    public const GOAL_DIFFERENCE = 6;    // risultato esatto = 18 + 3 + 3 + 6 = 30
    public const DECIDED_IN = 6;         // solo tabellone: nei 90', ai supplementari o ai rigori

    /** Esito (1 X 2) indovinato: spareggio della maglia nera. */
    public readonly bool $outcome;

    /** Risultato esatto: spareggio della classifica principale. */
    public readonly bool $exact;

    /** Punti già moltiplicati per il turno. */
    public readonly int $points;

    public function __construct(
        int $predictedHome,
        int $predictedAway,
        int $actualHome,
        int $actualAway,
        Stage $stage = Stage::Group,
        ?DecidedIn $predictedDecidedIn = null,
        ?DecidedIn $actualDecidedIn = null,
    ) {
        $this->outcome = ($predictedHome <=> $predictedAway) === ($actualHome <=> $actualAway);
        $this->exact = $predictedHome === $actualHome && $predictedAway === $actualAway;

        $decidedIn = $stage->isKnockout()
            && $actualDecidedIn !== null
            && $predictedDecidedIn === $actualDecidedIn;

        $points = ($this->outcome ? self::OUTCOME : 0)
            + ($predictedHome === $actualHome ? self::TEAM_GOALS : 0)
            + ($predictedAway === $actualAway ? self::TEAM_GOALS : 0)
            + ($predictedHome - $predictedAway === $actualHome - $actualAway ? self::GOAL_DIFFERENCE : 0)
            + ($decidedIn ? self::DECIDED_IN : 0);

        $this->points = $points * $stage->multiplier();
    }
}
