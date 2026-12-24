<?php

namespace App\Support;

use App\Enums\BracketStatus;
use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Group;
use Illuminate\Support\Collection;

/**
 * Punti di una schedina secondo docs/regolamento.md, divisi per voce.
 *
 * Legge i risultati e le squadre reali dalle partite del torneo, i pronostici
 * dalla schedina. Non salva niente.
 */
class EntryScore
{
    public const FIRST = 100;
    public const SECOND = 50;
    public const THIRD = 25;

    /** Partite dei gironi. */
    public readonly int $groupPoints;

    /** Squadre arrivate davvero al turno in cui il giocatore le ha messe. */
    public readonly int $arrivalPoints;

    /** Partite del tabellone indovinate: stessa sfida nello stesso turno. */
    public readonly int $matchPoints;

    /** Vincitrice, seconda e terza. */
    public readonly int $podiumPoints;

    /** Totale della schedina. */
    public readonly int $points;

    /** Risultati esatti, gironi e partite indovinate: spareggio della classifica principale. */
    public readonly int $exactCount;

    /** Esiti (1 X 2) indovinati, gironi e partite indovinate: spareggio della maglia nera. */
    public readonly int $outcomesCount;

    /** @var Collection<string, BracketMatch> partite del tabellone, per slot */
    private Collection $bracket;

    /** @param  ?Bracket  $bracket  tabellone della stessa schedina, se è già stato calcolato */
    public function __construct(private EntryStandings $data, ?Bracket $bracket = null)
    {
        $this->bracket = ($bracket ?? new Bracket($data))->matches();

        $groupScores = $this->scoreGroups();
        $matchScores = $this->scoreMatches();

        $this->groupPoints = $groupScores->sum('points');
        $this->arrivalPoints = $this->scoreArrivals();
        $this->matchPoints = $matchScores->sum('points');
        $this->podiumPoints = $this->scorePodium();
        $this->points = $this->groupPoints + $this->arrivalPoints + $this->matchPoints + $this->podiumPoints;

        $scores = $groupScores->concat($matchScores);
        $this->exactCount = $scores->where('exact', true)->count();
        $this->outcomesCount = $scores->where('outcome', true)->count();
    }

    /** @return Collection<int, MatchScore> partite giocate e pronosticate */
    private function scoreGroups(): Collection
    {
        return $this->data->groups
            ->flatMap(fn (Group $group) => $group->matches)
            ->filter(fn (FootballMatch $m) => $m->isPlayed() && $this->data->predictions->has($m->id))
            ->map(function (FootballMatch $m) {
                $prediction = $this->data->predictions[$m->id];

                return new MatchScore(
                    $prediction->home_goals, $prediction->away_goals,
                    $m->home_goals, $m->away_goals,
                );
            })
            ->values();
    }

    /**
     * Conta il turno, non la partita né l'avversario. Le due finali sono turni
     * separati. Le squadre contano anche se la loro partita è vuota o da
     * ricontrollare: ci sono arrivate dai gironi o da una partita valida.
     */
    private function scoreArrivals(): int
    {
        return $this->bracket
            ->groupBy(fn (BracketMatch $m) => $m->match->stage->value)
            ->sum(function (Collection $round) {
                $predicted = $round->flatMap(fn (BracketMatch $m) => [$m->home?->id, $m->away?->id])->filter();
                $actual = $round->flatMap(fn (BracketMatch $m) => [$m->match->home_team_id, $m->match->away_team_id])->filter();

                return $predicted->intersect($actual)->count() * $round->first()->match->stage->arrivalPoints();
            });
    }

    /** @return Collection<int, MatchScore> sfide indovinate e giocate */
    private function scoreMatches(): Collection
    {
        return $this->bracket
            ->filter(fn (BracketMatch $m) => $m->status === BracketStatus::Done)
            ->map(fn (BracketMatch $m) => $this->scoreMatch($m))
            ->filter()
            ->values();
    }

    /** Null se nella realtà questa sfida non c'è in questo turno, o non si è ancora giocata. */
    private function scoreMatch(BracketMatch $m): ?MatchScore
    {
        $real = $this->bracket
            ->map(fn (BracketMatch $other) => $other->match)
            ->first(fn (FootballMatch $r) => $r->stage === $m->match->stage
                && $r->isPlayed()
                && in_array([$r->home_team_id, $r->away_team_id], [[$m->home->id, $m->away->id], [$m->away->id, $m->home->id]], true));

        if (! $real) {
            return null;
        }

        // La sfida può essere in un'altra posizione del tabellone, con le squadre invertite.
        $sameSides = $real->home_team_id === $m->home->id;

        return new MatchScore(
            $m->prediction->home_goals, $m->prediction->away_goals,
            $sameSides ? $real->home_goals : $real->away_goals,
            $sameSides ? $real->away_goals : $real->home_goals,
            $real->stage,
            $m->prediction->decided_in, $real->decided_in,
        );
    }

    /** Conta chi arriva a ogni posto, contro chiunque. La terza c'è solo con la finale 3° posto. */
    private function scorePodium(): int
    {
        $points = 0;

        foreach ($this->bracket as $m) {
            $real = $m->match;

            if (! $m->winner() || ! $real->winner_team_id) {
                continue;
            }

            $winnerIsRight = $m->winner()->id === $real->winner_team_id;

            if ($real->stage === Stage::ThirdPlace) {
                $points += $winnerIsRight ? self::THIRD : 0;
            }

            if ($real->stage === Stage::Final) {
                $realLoserId = $real->winner_team_id === $real->home_team_id ? $real->away_team_id : $real->home_team_id;
                $points += $winnerIsRight ? self::FIRST : 0;
                $points += $m->loser()->id === $realLoserId ? self::SECOND : 0;
            }
        }

        return $points;
    }
}
