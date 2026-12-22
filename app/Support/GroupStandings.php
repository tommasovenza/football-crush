<?php

namespace App\Support;

use App\Enums\Tiebreaker;
use Illuminate\Support\Collection;

/**
 * Classifica di un girone calcolata da una lista di risultati.
 *
 * Vittoria 3 punti, pareggio 1. Contano solo le partite con un risultato.
 * Le parità si risolvono con i criteri del torneo, nell'ordine salvato;
 * dopo l'ultimo criterio: ranking FIFA (più alto = numero più basso, senza
 * ranking in fondo), poi ordine alfabetico.
 *
 * Scontri diretti: quando un criterio di scontri diretti divide un gruppo di
 * squadre a pari merito, le squadre ancora pari ripartono dal primo criterio
 * di scontri diretti, calcolato solo tra loro (come fa la UEFA).
 */
class GroupStandings
{
    private const H2H = [
        Tiebreaker::HeadToHeadPoints,
        Tiebreaker::HeadToHeadGoalDifference,
        Tiebreaker::HeadToHeadGoalsScored,
    ];

    /** @var array<int, array{home: int, away: int, home_goals: int, away_goals: int}> */
    private array $results;

    /** @var array<int, Tiebreaker> */
    private array $criteria;

    /**
     * @param  Collection  $teams  squadre del girone (id, name, fifa_ranking)
     * @param  iterable  $results  risultati: home, away (id squadra), home_goals, away_goals
     * @param  iterable<Tiebreaker>  $criteria  criteri del torneo in ordine
     */
    public function __construct(private Collection $teams, iterable $results, iterable $criteria)
    {
        $this->results = collect($results)->values()->all();
        $this->criteria = collect($criteria)->values()->all();
    }

    /**
     * Righe ordinate: team, played, won, drawn, lost, goals_for, goals_against,
     * goal_difference, points.
     *
     * @return array<int, array<string, mixed>>
     */
    public function rows(): array
    {
        $ids = $this->teams->pluck('id')->all();
        $stats = $this->stats($ids);
        $ordered = $this->order($ids, 0, null);

        return array_map(
            fn (int $id) => ['team' => $this->teams->firstWhere('id', $id)] + $stats[$id],
            $ordered,
        );
    }

    /**
     * Ordina un gruppo di squadre a pari merito a partire dal criterio $index.
     * $restartAt è l'indice del primo criterio di scontri diretti, se sono già
     * entrati in gioco.
     */
    private function order(array $ids, int $index, ?int $restartAt): array
    {
        if (count($ids) <= 1) {
            return $ids;
        }

        if ($index >= count($this->criteria)) {
            return $this->fallback($ids);
        }

        $criterion = $this->criteria[$index];
        $isH2h = in_array($criterion, self::H2H, true);

        // Le statistiche degli scontri diretti si calcolano solo tra le squadre del gruppo.
        $stats = $this->stats($ids, onlyBetween: $isH2h);

        $buckets = [];
        foreach ($ids as $id) {
            $buckets[$this->value($criterion, $stats[$id])][] = $id;
        }
        krsort($buckets, SORT_NUMERIC);

        $split = count($buckets) > 1;
        if ($isH2h && $restartAt === null) {
            $restartAt = $index;
        }

        $ordered = [];
        foreach ($buckets as $tied) {
            $next = ($isH2h && $split && count($tied) > 1 && count($tied) < count($ids))
                ? $restartAt
                : $index + 1;
            array_push($ordered, ...$this->order($tied, $next, $restartAt));
        }

        return $ordered;
    }

    private function value(Tiebreaker $criterion, array $s): int
    {
        return match ($criterion) {
            Tiebreaker::Points, Tiebreaker::HeadToHeadPoints => $s['points'],
            Tiebreaker::GoalDifference, Tiebreaker::HeadToHeadGoalDifference => $s['goal_difference'],
            Tiebreaker::GoalsScored, Tiebreaker::HeadToHeadGoalsScored => $s['goals_for'],
        };
    }

    /** Riserva finale: ranking FIFA, poi nome. */
    private function fallback(array $ids): array
    {
        return $this->teams
            ->whereIn('id', $ids)
            ->sortBy([
                fn ($a, $b) => ($a->fifa_ranking ?? PHP_INT_MAX) <=> ($b->fifa_ranking ?? PHP_INT_MAX),
                fn ($a, $b) => strcoll($a->name, $b->name),
            ])
            ->pluck('id')
            ->all();
    }

    private function stats(array $ids, bool $onlyBetween = false): array
    {
        $empty = ['played' => 0, 'won' => 0, 'drawn' => 0, 'lost' => 0, 'goals_for' => 0, 'goals_against' => 0, 'goal_difference' => 0, 'points' => 0];
        $stats = array_fill_keys($ids, $empty);

        foreach ($this->results as $r) {
            $inHome = isset($stats[$r['home']]);
            $inAway = isset($stats[$r['away']]);
            if ($onlyBetween ? !($inHome && $inAway) : !($inHome || $inAway)) {
                continue;
            }
            if ($inHome) {
                $this->add($stats[$r['home']], $r['home_goals'], $r['away_goals']);
            }
            if ($inAway) {
                $this->add($stats[$r['away']], $r['away_goals'], $r['home_goals']);
            }
        }

        return $stats;
    }

    private function add(array &$s, int $for, int $against): void
    {
        $s['played']++;
        $s['goals_for'] += $for;
        $s['goals_against'] += $against;
        $s['goal_difference'] = $s['goals_for'] - $s['goals_against'];

        match ($for <=> $against) {
            1 => [$s['won']++, $s['points'] += 3],
            0 => [$s['drawn']++, $s['points'] += 1],
            -1 => $s['lost']++,
        };
    }
}
