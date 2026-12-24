<?php

namespace App\Support;

use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Group;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Collection;

/** Classifiche vere dei gironi: contano solo le partite già giocate. */
class RealStandings
{
    /** @var Collection<int, Group> con squadre e partite */
    public readonly Collection $groups;

    /** @var array<int, array> righe della classifica per group_id */
    public readonly array $standings;

    /** @var array<int, array<int, array<int, int>>> per group_id, gli id delle squadre pari in tutto */
    private array $ties;

    public function __construct(public readonly Tournament $tournament)
    {
        $this->groups = $tournament->groups()
            ->with(['teams', 'matches' => fn ($q) => $q->where('stage', Stage::Group)
                ->with(['homeTeam', 'awayTeam'])
                ->orderBy('kickoff_at')])
            ->get();

        $tables = $this->groups->mapWithKeys(fn (Group $group) => [$group->id => new GroupStandings(
            $group->teams, $this->results($group), $tournament->tiebreakers ?? [],
        )]);
        $this->standings = $tables->map->rows()->all();
        $this->ties = $tables->map->ties()->all();
    }

    private function results(Group $group): Collection
    {
        return $group->matches
            ->filter(fn (FootballMatch $m) => $m->hasTeams() && $m->isPlayed())
            ->map(fn (FootballMatch $m) => [
                'home' => $m->home_team_id, 'away' => $m->away_team_id,
                'home_goals' => $m->home_goals, 'away_goals' => $m->away_goals,
            ]);
    }

    /** Partite dei gironi ancora senza risultato. */
    public function missingCount(): int
    {
        return $this->groups->sum(fn (Group $g) => $g->matches->reject->isPlayed()->count());
    }

    public function isComplete(): bool
    {
        return $this->groups->isNotEmpty()
            && $this->groups->every(fn (Group $g) => $g->teams->isNotEmpty() && $g->matches->isNotEmpty())
            && $this->missingCount() === 0;
    }

    public function qualified(): QualifiedTeams
    {
        return new QualifiedTeams($this->tournament, $this->groups, $this->standings);
    }

    /**
     * Parità totali che possono cambiare chi passa. Il calcolo le risolve con ranking FIFA
     * e ordine alfabetico, il torneo vero magari con il fair play.
     *
     * @return array<int, array{where: string, teams: array<int, Team>}>
     */
    public function doubts(): array
    {
        $useful = $this->tournament->qualifiers_per_group + ($this->tournament->best_thirds > 0 ? 1 : 0);
        $doubts = [];

        foreach ($this->groups as $group) {
            $order = array_map(fn (array $row) => $row['team']->id, $this->standings[$group->id]);
            foreach ($this->ties[$group->id] as $ids) {
                if (array_intersect($ids, array_slice($order, 0, $useful))) {
                    $doubts[] = ['where' => 'Girone '.$group->name, 'teams' => $group->teams->whereIn('id', $ids)->sortBy('name')->values()->all()];
                }
            }
        }

        if ($tied = $this->qualified()->tiedThirds()) {
            $doubts[] = ['where' => 'Migliori terze', 'teams' => $tied];
        }

        return $doubts;
    }
}
