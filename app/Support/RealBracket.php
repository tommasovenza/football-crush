<?php

namespace App\Support;

use App\Enums\DecidedIn;
use App\Models\FootballMatch;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Risultati veri del tabellone. Quando si sa chi passa, vincente (W:) e
 * perdente (L:) entrano da sole nelle partite del turno dopo.
 *
 * Una partita già giocata non cambia mai squadre da sola: prima di cambiare
 * chi passa bisogna togliere il suo risultato (blockedBy).
 */
class RealBracket
{
    public function __construct(private Tournament $tournament)
    {
    }

    /**
     * Partite già giocate che impediscono di cambiare chi passa in $match.
     *
     * @param  ?int  $winnerId  chi passerebbe ora; null se si toglie il risultato
     * @return Collection<int, FootballMatch>
     */
    public function blockedBy(FootballMatch $match, ?int $winnerId): Collection
    {
        return $match->winner_team_id === $winnerId
            ? collect()
            : $this->nextMatches($match)->filter->isPlayed()->values();
    }

    /** Salva il risultato e manda avanti le squadre. Chi chiama ha già controllato blockedBy(). */
    public function record(FootballMatch $match, int $home, int $away, DecidedIn $decidedIn, int $winnerId): void
    {
        $this->save($match, [
            'home_goals' => $home, 'away_goals' => $away,
            'decided_in' => $decidedIn, 'winner_team_id' => $winnerId,
        ]);
    }

    /** Toglie il risultato: nel turno dopo il posto torna vuoto. */
    public function clear(FootballMatch $match): void
    {
        $this->save($match, ['home_goals' => null, 'away_goals' => null, 'decided_in' => null, 'winner_team_id' => null]);
    }

    private function save(FootballMatch $match, array $result): void
    {
        DB::transaction(function () use ($match, $result) {
            $match->update($result);

            $winnerId = $match->winner_team_id;
            $loserId = match ($winnerId) {
                null => null,
                $match->home_team_id => $match->away_team_id,
                default => $match->home_team_id,
            };

            foreach ($this->nextMatches($match) as $next) {
                foreach (['home', 'away'] as $side) {
                    match ($next->{$side.'_source'}) {
                        'W:'.$match->slot => $next->{$side.'_team_id'} = $winnerId,
                        'L:'.$match->slot => $next->{$side.'_team_id'} = $loserId,
                        default => null,
                    };
                }
                $next->save();
            }
        });
    }

    /** @return Collection<int, FootballMatch> partite in cui vanno la vincente o la perdente */
    private function nextMatches(FootballMatch $match): Collection
    {
        $sources = ['W:'.$match->slot, 'L:'.$match->slot];

        return $this->tournament->matches()
            ->where(fn ($q) => $q->whereIn('home_source', $sources)->orWhereIn('away_source', $sources))
            ->with(['homeTeam', 'awayTeam'])
            ->get();
    }
}
