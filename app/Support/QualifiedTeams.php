<?php

namespace App\Support;

use App\Models\Group;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Collection;

/**
 * Chi passa dai gironi al tabellone, date le classifiche: le stesse regole per
 * i pronostici e per i risultati veri.
 *
 * Migliori terze: punti, differenza reti, gol fatti, poi ranking FIFA e
 * ordine alfabetico (gli stessi criteri di riserva dei gironi).
 */
class QualifiedTeams
{
    /**
     * @param  Collection<int, Group>  $groups
     * @param  array<int, array>  $standings  righe della classifica per group_id
     */
    public function __construct(private Tournament $tournament, private Collection $groups, private array $standings)
    {
    }

    /**
     * Terze classificate in ordine, con il nome del girone.
     *
     * @return array<int, array> righe della classifica + 'group' (nome)
     */
    public function rankedThirds(): array
    {
        $position = $this->tournament->qualifiers_per_group;

        return $this->groups
            ->map(fn (Group $g) => isset($this->standings[$g->id][$position])
                ? $this->standings[$g->id][$position] + ['group' => $g->name]
                : null)
            ->filter()
            ->sort(fn ($a, $b) => self::thirdKey($b) <=> self::thirdKey($a)
                ?: ($a['team']->fifa_ranking ?? PHP_INT_MAX) <=> ($b['team']->fifa_ranking ?? PHP_INT_MAX)
                ?: strcoll($a['team']->name, $b['team']->name))
            ->values()
            ->all();
    }

    /** Nomi dei gironi le cui terze passano il turno. */
    public function qualifiedThirdGroups(): array
    {
        return array_column(array_slice($this->rankedThirds(), 0, $this->tournament->best_thirds), 'group');
    }

    /**
     * Terze pari in tutto a cavallo dell'ultimo posto utile: chi passa lo decide solo la riserva.
     *
     * @return array<int, Team>
     */
    public function tiedThirds(): array
    {
        $ranked = $this->rankedThirds();
        $cut = $this->tournament->best_thirds;

        if ($cut === 0 || ! isset($ranked[$cut]) || self::thirdKey($ranked[$cut - 1]) !== self::thirdKey($ranked[$cut])) {
            return [];
        }

        return array_column(array_filter($ranked, fn ($r) => self::thirdKey($r) === self::thirdKey($ranked[$cut])), 'team');
    }

    /**
     * Squadre dei source che dipendono dai gironi: '1A' (posizione nel girone)
     * e '3ADEF' (migliore terza). Gli altri source vengono ignorati.
     *
     * @param  iterable<string|null>  $sources
     * @return array<string, Team|null>  source => squadra
     */
    public function resolve(iterable $sources): array
    {
        $sources = collect($sources)->filter(fn ($s) => preg_match('/^[1-9][A-Z]+$/', $s ?? ''));
        $thirds = ThirdPlaceAllocation::allocate(
            $sources->filter(fn ($s) => preg_match('/^3[A-Z]{2,}$/', $s))->values()->all(),
            $this->qualifiedThirdGroups(),
        );

        return $sources->mapWithKeys(fn (string $s) => [$s => strlen($s) === 2
            ? $this->teamAt($s[1], (int) $s[0])
            : (isset($thirds[$s]) ? $this->teamAt($thirds[$s], 3) : null),
        ])->all();
    }

    private function teamAt(string $groupName, int $position): ?Team
    {
        $group = $this->groups->firstWhere('name', $groupName);

        return $group ? ($this->standings[$group->id][$position - 1]['team'] ?? null) : null;
    }

    /** @return array{int, int, int} */
    private static function thirdKey(array $row): array
    {
        return [$row['points'], $row['goal_difference'], $row['goals_for']];
    }
}
