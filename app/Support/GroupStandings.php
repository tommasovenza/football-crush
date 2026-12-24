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
 * Scontri diretti (come fa la UEFA): punti, differenza reti e gol si guardano
 * tutti tra le stesse squadre a pari merito. Solo se dopo i tre criteri alcune
 * sono ancora pari, si ripetono soltanto tra loro.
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

    /** @var array<int, array<int, int>> gruppi di id risolti solo dalla riserva finale */
    private array $ties = [];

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
        $this->ties = [];
        $ids = $this->teams->pluck('id')->all();
        $stats = $this->stats($ids);
        $ordered = $this->order($ids, 0);

        return array_map(
            fn (int $id) => ['team' => $this->teams->firstWhere('id', $id)] + $stats[$id],
            $ordered,
        );
    }

    /**
     * Squadre pari in tutti i criteri del torneo, dopo rows(): l'ordine tra loro
     * viene solo da ranking FIFA e nome.
     *
     * @return array<int, array<int, int>> gruppi di id
     */
    public function ties(): array
    {
        return $this->ties;
    }

    /** Ordina un gruppo di squadre a pari merito a partire dal criterio $index. */
    private function order(array $ids, int $index): array
    {
        if (count($ids) <= 1) {
            return $ids;
        }

        if ($index >= count($this->criteria)) {
            $this->ties[] = $ids;

            return $this->fallback($ids);
        }

        // I criteri di scontri diretti consecutivi valgono come uno solo, calcolato
        // tra tutte le squadre del gruppo.
        $isH2h = $this->isH2h($index);
        $next = $index + 1;
        while ($isH2h && $this->isH2h($next)) {
            $next++;
        }
        $criteria = array_slice($this->criteria, $index, $next - $index);
        $stats = $this->stats($ids, onlyBetween: $isH2h);
        $key = fn (int $id) => array_map(fn (Tiebreaker $c) => $this->value($c, $stats[$id]), $criteria);

        $ordered = [];
        foreach (collect($ids)->groupBy(fn (int $id) => implode('|', $key($id)))
            ->sort(fn ($a, $b) => $key($b->first()) <=> $key($a->first())) as $tied) {
            // Alcune squadre ancora pari: gli scontri diretti ripartono solo tra loro.
            $restart = $isH2h && $tied->count() < count($ids);
            array_push($ordered, ...$this->order($tied->all(), $restart ? $index : $next));
        }

        return $ordered;
    }

    private function isH2h(int $index): bool
    {
        return in_array($this->criteria[$index] ?? null, self::H2H, true);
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
