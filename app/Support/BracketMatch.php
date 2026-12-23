<?php

namespace App\Support;

use App\Enums\BracketStatus;
use App\Models\FootballMatch;
use App\Models\Prediction;
use App\Models\Team;

/**
 * Una partita del tabellone di una schedina: le squadre che risultano ora
 * e il pronostico salvato, che vale solo se era per queste stesse squadre.
 */
class BracketMatch
{
    public readonly BracketStatus $status;

    public function __construct(
        public readonly FootballMatch $match,
        public readonly ?Team $home,
        public readonly ?Team $away,
        public readonly ?Prediction $prediction,
    ) {
        $this->status = match (true) {
            ! $home || ! $away => BracketStatus::Waiting,
            ! $prediction => BracketStatus::Empty,
            $this->predictionFits() => BracketStatus::Done,
            default => BracketStatus::Stale,
        };
    }

    private function predictionFits(): bool
    {
        return $this->prediction->home_team_id === $this->home->id
            && $this->prediction->away_team_id === $this->away->id
            && in_array($this->prediction->winner_team_id, [$this->home->id, $this->away->id], true);
    }

    /** Chi passa il turno: solo se il pronostico è valido. */
    public function winner(): ?Team
    {
        if ($this->status !== BracketStatus::Done) {
            return null;
        }

        return $this->prediction->winner_team_id === $this->home->id ? $this->home : $this->away;
    }

    /** Chi viene eliminato (le perdenti delle semifinali giocano la finale 3° posto). */
    public function loser(): ?Team
    {
        $winner = $this->winner();

        return $winner ? ($winner->is($this->home) ? $this->away : $this->home) : null;
    }
}
