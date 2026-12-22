<?php

namespace App\Support;

use App\Enums\Stage;
use App\Models\Entry;
use App\Models\Group;
use Illuminate\Support\Collection;

/**
 * Classifiche di tutti i gironi secondo i pronostici di una schedina,
 * con chi passa il turno: le prime di ogni girone e le migliori terze.
 *
 * Migliori terze: punti, differenza reti, gol fatti, poi ranking FIFA e
 * ordine alfabetico (gli stessi criteri di riserva dei gironi).
 */
class EntryStandings
{
    /** @var Collection<int, Group> */
    public readonly Collection $groups;

    /** @var Collection<int, \App\Models\Prediction> per match_id */
    public readonly Collection $predictions;

    /** @var array<int, array> righe della classifica per group_id */
    public readonly array $standings;

    public function __construct(public readonly Entry $entry)
    {
        $tournament = $entry->tournament;

        $this->groups = $tournament->groups()
            ->with(['matches' => fn ($q) => $q->where('stage', Stage::Group)
                ->with(['homeTeam', 'awayTeam'])
                ->orderBy('kickoff_at')])
            ->with('teams')
            ->get();

        $this->predictions = $entry->predictions()->get()->keyBy('match_id');

        $this->standings = $this->groups->mapWithKeys(fn (Group $group) => [
            $group->id => $this->standingsFor($group),
        ])->all();
    }

    private function standingsFor(Group $group): array
    {
        if ($group->teams->isEmpty()) {
            return [];
        }

        $results = $group->matches
            ->filter(fn ($m) => $m->home_team_id && $m->away_team_id && $this->predictions->has($m->id))
            ->map(fn ($m) => [
                'home' => $m->home_team_id,
                'away' => $m->away_team_id,
                'home_goals' => $this->predictions[$m->id]->home_goals,
                'away_goals' => $this->predictions[$m->id]->away_goals,
            ]);

        return (new GroupStandings($group->teams, $results, $this->entry->tournament->tiebreakers ?? []))->rows();
    }

    /** Partite dei gironi ancora senza pronostico. */
    public function missingCount(): int
    {
        return $this->groups->sum(fn (Group $g) => $g->matches->reject(fn ($m) => $this->predictions->has($m->id))->count());
    }

    public function isComplete(): bool
    {
        return $this->groups->isNotEmpty()
            && $this->groups->every(fn (Group $g) => $g->teams->isNotEmpty())
            && $this->missingCount() === 0;
    }

    /**
     * Terze classificate in ordine, con il nome del girone.
     *
     * @return array<int, array> righe della classifica + 'group' (nome)
     */
    public function rankedThirds(): array
    {
        $position = $this->entry->tournament->qualifiers_per_group;

        return $this->groups
            ->map(fn (Group $g) => isset($this->standings[$g->id][$position])
                ? $this->standings[$g->id][$position] + ['group' => $g->name]
                : null)
            ->filter()
            ->sort(fn ($a, $b) => [$b['points'], $b['goal_difference'], $b['goals_for']] <=> [$a['points'], $a['goal_difference'], $a['goals_for']]
                ?: ($a['team']->fifa_ranking ?? PHP_INT_MAX) <=> ($b['team']->fifa_ranking ?? PHP_INT_MAX)
                ?: strcoll($a['team']->name, $b['team']->name))
            ->values()
            ->all();
    }

    /** Nomi dei gironi le cui terze passano il turno. */
    public function qualifiedThirdGroups(): array
    {
        return array_column(array_slice($this->rankedThirds(), 0, $this->entry->tournament->best_thirds), 'group');
    }
}
