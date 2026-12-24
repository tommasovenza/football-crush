<?php

namespace Tests\Concerns;

use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\Entry;
use App\Support\Bracket;
use App\Support\EntryStandings;

/** Compila una schedina intera nei test. */
trait FillsEntries
{
    private function bracketOf(Entry $entry): Bracket
    {
        return new Bracket(new EntryStandings($entry->fresh('tournament')));
    }

    /**
     * Gironi 0-0, salvo i risultati indicati, e tabellone completo: passa sempre la squadra di casa.
     *
     * @param  array<string, array{int, int}>  $groupScores  gol per slot, per esempio ['A-1' => [2, 1]]
     */
    private function fillEntry(Entry $entry, array $groupScores = []): void
    {
        foreach ($entry->tournament->matches()->where('stage', Stage::Group)->get() as $m) {
            [$home, $away] = $groupScores[$m->slot] ?? [0, 0];
            $entry->predictions()->create(['match_id' => $m->id, 'home_goals' => $home, 'away_goals' => $away]);
        }

        foreach ([Stage::RoundOf16, Stage::QuarterFinal, Stage::SemiFinal, Stage::Final] as $stage) {
            foreach ($this->bracketOf($entry)->matches()->filter(fn ($m) => $m->match->stage === $stage) as $m) {
                $entry->predictions()->create([
                    'match_id' => $m->match->id, 'home_goals' => 1, 'away_goals' => 0,
                    'home_team_id' => $m->home->id, 'away_team_id' => $m->away->id,
                    'winner_team_id' => $m->home->id, 'decided_in' => DecidedIn::Regular,
                ]);
            }
        }
    }

    /** Cambia chi passa in una partita: quella del turno dopo diventa da ricontrollare. */
    private function flipWinner(Entry $entry, string $slot): void
    {
        $match = $entry->tournament->matches()->where('slot', $slot)->firstOrFail();
        $prediction = $entry->predictions()->where('match_id', $match->id)->firstOrFail();
        $prediction->update(['home_goals' => 0, 'away_goals' => 1, 'winner_team_id' => $prediction->away_team_id]);
    }
}
