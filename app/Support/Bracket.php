<?php

namespace App\Support;

use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Team;
use Illuminate\Support\Collection;

/**
 * Tabellone costruito dalle classifiche dei gironi di una schedina.
 * Per ora solo gli ottavi: i turni successivi dipendono dai risultati del tabellone.
 */
class Bracket
{
    public function __construct(private EntryStandings $data) {}

    /**
     * Partite degli ottavi con le squadre risolte.
     *
     * @return Collection<int, array{match: FootballMatch, home: ?Team, away: ?Team}>
     */
    public function roundOf16(): Collection
    {
        $matches = $this->data->entry->tournament->matches()
            ->where('stage', Stage::RoundOf16)
            ->orderBy('id')
            ->get();

        $thirdSlots = $matches->flatMap(fn ($m) => [$m->home_source, $m->away_source])
            ->filter(fn ($s) => preg_match('/^3[A-Z]{2,}$/', $s))
            ->values()->all();
        $thirds = ThirdPlaceAllocation::allocate($thirdSlots, $this->data->qualifiedThirdGroups());

        return $matches->map(fn (FootballMatch $m) => [
            'match' => $m,
            'home' => $this->resolve($m->home_source, $thirds),
            'away' => $this->resolve($m->away_source, $thirds),
        ]);
    }

    /** Squadra di un source: '1A' (posizione nel girone) o '3ADEF' (migliore terza). */
    public function resolve(string $source, array $thirds = []): ?Team
    {
        if (preg_match('/^([1-9])([A-Z])$/', $source, $m)) {
            return $this->teamAt($m[2], (int) $m[1]);
        }

        if (preg_match('/^3[A-Z]{2,}$/', $source) && isset($thirds[$source])) {
            return $this->teamAt($thirds[$source], 3);
        }

        return null;
    }

    private function teamAt(string $groupName, int $position): ?Team
    {
        $group = $this->data->groups->firstWhere('name', $groupName);

        return $group ? ($this->data->standings[$group->id][$position - 1]['team'] ?? null) : null;
    }
}
