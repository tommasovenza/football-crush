<?php

namespace App\Support;

use App\Enums\QualifiersStatus;
use App\Models\FootballMatch;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Squadre vere del primo turno del tabellone: quelle calcolate dai gironi e
 * quelle confermate dall'admin. Il calcolo non entra mai da solo nelle partite,
 * perché una parità totale può risolversi con criteri che non registriamo.
 */
class RealQualifiers
{
    public readonly RealStandings $standings;

    /** @var Collection<int, FootballMatch> partite le cui squadre arrivano dai gironi */
    public readonly Collection $matches;

    /** @var array<string, Team|null> source => squadra calcolata; vuoto con i gironi non finiti */
    public readonly array $computed;

    public readonly QualifiersStatus $status;

    public function __construct(public readonly Tournament $tournament)
    {
        $this->standings = new RealStandings($tournament);

        $this->matches = $tournament->matches()
            ->whereNull('group_id')
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('id')
            ->get()
            ->filter(fn (FootballMatch $m) => preg_match('/^[1-9][A-Z]+$/', $m->home_source ?? '')
                && preg_match('/^[1-9][A-Z]+$/', $m->away_source ?? ''))
            ->values();

        $this->computed = $this->standings->isComplete()
            ? $this->standings->qualified()->resolve($this->matches->flatMap(fn ($m) => [$m->home_source, $m->away_source]))
            : [];

        $confirmed = $tournament->confirmed_qualifiers;
        $this->status = match (true) {
            // Confronto con ==: MySQL può cambiare l'ordine delle chiavi JSON.
            $confirmed !== null => $confirmed == $this->computedIds() ? QualifiersStatus::Confirmed : QualifiersStatus::Changed,
            $this->computed !== [] => QualifiersStatus::Ready,
            default => QualifiersStatus::Waiting,
        };
    }

    /** @return array<string, int|null> */
    private function computedIds(): array
    {
        return array_map(fn (?Team $t) => $t?->id, $this->computed);
    }

    /** Cambia quando cambia il calcolo: serve a riconoscere una pagina vecchia. */
    public function fingerprint(): string
    {
        return md5(json_encode($this->computedIds()));
    }

    /** Squadre possibili per un source: quelle dei suoi gironi. */
    public function candidates(string $source): Collection
    {
        return $this->standings->groups
            ->whereIn('name', str_split(substr($source, 1)))
            ->flatMap->teams
            ->sortBy('name')
            ->values();
    }

    /** @param  array<string, int>  $teams  source => id squadra, già controllati */
    public function confirm(array $teams): void
    {
        DB::transaction(function () use ($teams) {
            foreach ($this->matches as $match) {
                $match->update([
                    'home_team_id' => $teams[$match->home_source],
                    'away_team_id' => $teams[$match->away_source],
                ]);
            }
            $this->tournament->update(['confirmed_qualifiers' => $this->computedIds()]);
        });
    }
}
