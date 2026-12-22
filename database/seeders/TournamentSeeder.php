<?php

namespace Database\Seeders;

use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Team;
use App\Models\Tournament;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;

/**
 * Base comune per i seeder dei tornei: crea gironi, partite dei gironi e tabellone.
 *
 * Notazione dei source:
 *  - "A1"     = squadra in posizione 1 del sorteggio del girone A
 *  - "1A"     = prima classificata del girone A
 *  - "3ADEF"  = migliore terza tra i gironi A, D, E, F
 *  - "W:QF-1" = vincente della partita QF-1, "L:SF-1" = perdente della SF-1
 */
abstract class TournamentSeeder extends Seeder
{
    /** Calendario di un girone da 4 per posizione di sorteggio (giornate 1, 2, 3). */
    protected const GROUP_FIXTURES = [[1, 2], [3, 4], [1, 3], [2, 4], [4, 1], [2, 3]];

    /**
     * @param  array<string, array<int, string|null>>  $groups  nome girone => flag_code in ordine di sorteggio (null = da sorteggiare)
     */
    protected function createGroups(Tournament $tournament, array $groups): void
    {
        foreach ($groups as $name => $flags) {
            $group = $tournament->groups()->create(['name' => $name]);

            $teamIds = [];
            foreach ($flags as $i => $flag) {
                $position = $i + 1;
                if ($flag !== null) {
                    $team = Team::where('flag_code', $flag)->firstOrFail();
                    $group->teams()->attach($team->id, ['position' => $position]);
                    $teamIds[$position] = $team->id;
                }
            }

            foreach (self::GROUP_FIXTURES as $n => [$home, $away]) {
                FootballMatch::create([
                    'tournament_id' => $tournament->id,
                    'stage' => Stage::Group,
                    'group_id' => $group->id,
                    'slot' => "{$name}-".($n + 1),
                    'home_source' => "{$name}{$home}",
                    'away_source' => "{$name}{$away}",
                    'home_team_id' => $teamIds[$home] ?? null,
                    'away_team_id' => $teamIds[$away] ?? null,
                ]);
            }
        }
    }

    /**
     * @param  array<string, array{0: Stage, 1: string, 2: string}>  $bracket  slot => [fase, source casa, source trasferta]
     */
    protected function createBracket(Tournament $tournament, array $bracket): void
    {
        foreach ($bracket as $slot => [$stage, $home, $away]) {
            FootballMatch::create([
                'tournament_id' => $tournament->id,
                'stage' => $stage,
                'slot' => $slot,
                'home_source' => $home,
                'away_source' => $away,
            ]);
        }
    }

    /**
     * Imposta l'orario d'inizio delle partite. Orari in ora locale del torneo, salvati in UTC.
     *
     * @param  array<string, string>  $kickoffs  slot => 'Y-m-d H:i' in ora locale
     */
    protected function setKickoffs(Tournament $tournament, array $kickoffs, string $timezone): void
    {
        foreach ($kickoffs as $slot => $local) {
            $tournament->matches()->where('slot', $slot)->firstOrFail()->update([
                'kickoff_at' => Carbon::parse($local, $timezone)->utc(),
            ]);
        }
    }
}
