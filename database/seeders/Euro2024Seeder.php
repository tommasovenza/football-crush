<?php

namespace Database\Seeders;

use App\Enums\Stage;
use App\Enums\Tiebreaker;
use App\Models\Tournament;

/**
 * Europei 2024: torneo di prova (24 squadre, 6 gironi, 4 migliori terze, niente finale 3° posto).
 * Gironi e tabellone reali; risultati non ancora caricati.
 */
class Euro2024Seeder extends TournamentSeeder
{
    public function run(): void
    {
        $tournament = Tournament::create([
            'name' => 'Europei',
            'edition' => 'Germania 2024',
            'slug' => 'europei-2024',
            'qualifiers_per_group' => 2,
            'best_thirds' => 4,
            'tiebreakers' => Tiebreaker::uefa(),
            'predictions_close_at' => '2024-06-14 19:00:00', // 21:00 ora di Monaco, in UTC
        ]);

        $this->createGroups($tournament, [
            'A' => ['de', 'gb-sct', 'hu', 'ch'],
            'B' => ['es', 'hr', 'it', 'al'],
            'C' => ['si', 'dk', 'rs', 'gb-eng'],
            'D' => ['pl', 'nl', 'at', 'fr'],
            'E' => ['be', 'sk', 'ro', 'ua'],
            'F' => ['tr', 'ge', 'pt', 'cz'],
        ]);

        // Tabellone ufficiale (partite 37-51). Le terze dipendono da quali gironi le esprimono (tabella UEFA).
        $this->createBracket($tournament, [
            'R16-1' => [Stage::RoundOf16, '1A', '2C'],
            'R16-2' => [Stage::RoundOf16, '2A', '2B'],
            'R16-3' => [Stage::RoundOf16, '1B', '3ADEF'],
            'R16-4' => [Stage::RoundOf16, '1C', '3DEF'],
            'R16-5' => [Stage::RoundOf16, '1F', '3ABC'],
            'R16-6' => [Stage::RoundOf16, '2D', '2E'],
            'R16-7' => [Stage::RoundOf16, '1E', '3ABCD'],
            'R16-8' => [Stage::RoundOf16, '1D', '2F'],
            'QF-1' => [Stage::QuarterFinal, 'W:R16-3', 'W:R16-1'],
            'QF-2' => [Stage::QuarterFinal, 'W:R16-5', 'W:R16-6'],
            'QF-3' => [Stage::QuarterFinal, 'W:R16-4', 'W:R16-2'],
            'QF-4' => [Stage::QuarterFinal, 'W:R16-7', 'W:R16-8'],
            'SF-1' => [Stage::SemiFinal, 'W:QF-1', 'W:QF-2'],
            'SF-2' => [Stage::SemiFinal, 'W:QF-3', 'W:QF-4'],
            'F' => [Stage::Final, 'W:SF-1', 'W:SF-2'],
        ]);

        // Calendario ufficiale, ora di Germania (CEST).
        $this->setKickoffs($tournament, [
            'A-1' => '2024-06-14 21:00', 'A-2' => '2024-06-15 15:00', 'A-3' => '2024-06-19 18:00',
            'A-4' => '2024-06-19 21:00', 'A-5' => '2024-06-23 21:00', 'A-6' => '2024-06-23 21:00',
            'B-1' => '2024-06-15 18:00', 'B-2' => '2024-06-15 21:00', 'B-3' => '2024-06-20 21:00',
            'B-4' => '2024-06-19 15:00', 'B-5' => '2024-06-24 21:00', 'B-6' => '2024-06-24 21:00',
            'C-1' => '2024-06-16 18:00', 'C-2' => '2024-06-16 21:00', 'C-3' => '2024-06-20 15:00',
            'C-4' => '2024-06-20 18:00', 'C-5' => '2024-06-25 21:00', 'C-6' => '2024-06-25 21:00',
            'D-1' => '2024-06-16 15:00', 'D-2' => '2024-06-17 21:00', 'D-3' => '2024-06-21 18:00',
            'D-4' => '2024-06-21 21:00', 'D-5' => '2024-06-25 18:00', 'D-6' => '2024-06-25 18:00',
            'E-1' => '2024-06-17 18:00', 'E-2' => '2024-06-17 15:00', 'E-3' => '2024-06-22 21:00',
            'E-4' => '2024-06-21 15:00', 'E-5' => '2024-06-26 18:00', 'E-6' => '2024-06-26 18:00',
            'F-1' => '2024-06-18 18:00', 'F-2' => '2024-06-18 21:00', 'F-3' => '2024-06-22 18:00',
            'F-4' => '2024-06-22 15:00', 'F-5' => '2024-06-26 21:00', 'F-6' => '2024-06-26 21:00',
            'R16-1' => '2024-06-29 21:00', 'R16-2' => '2024-06-29 18:00',
            'R16-3' => '2024-06-30 21:00', 'R16-4' => '2024-06-30 18:00',
            'R16-5' => '2024-07-01 21:00', 'R16-6' => '2024-07-01 18:00',
            'R16-7' => '2024-07-02 18:00', 'R16-8' => '2024-07-02 21:00',
            'QF-1' => '2024-07-05 18:00', 'QF-2' => '2024-07-05 21:00',
            'QF-3' => '2024-07-06 18:00', 'QF-4' => '2024-07-06 21:00',
            'SF-1' => '2024-07-09 21:00', 'SF-2' => '2024-07-10 21:00',
            'F' => '2024-07-14 21:00',
        ], 'Europe/Berlin');
    }
}
