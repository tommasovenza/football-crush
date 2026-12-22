<?php

namespace Database\Seeders;

use App\Enums\Stage;
use App\Enums\Tiebreaker;
use App\Models\Tournament;

/**
 * Mondiali femminili 2027 (Brasile): 32 squadre, 8 gironi da 4, passano le prime due.
 * Gironi SEGNAPOSTO: squadre da inserire dopo il sorteggio.
 * Tabellone: schema del 2023 (8 gironi), da verificare sul calendario ufficiale 2027.
 */
class WomensWorldCup2027Seeder extends TournamentSeeder
{
    public function run(): void
    {
        $tournament = Tournament::create([
            'name' => 'Mondiali femminili',
            'edition' => 'Brasil 2027',
            'slug' => 'mondiali-femminili-2027',
            'qualifiers_per_group' => 2,
            'best_thirds' => 0,
            'tiebreakers' => Tiebreaker::fifa(),
            'predictions_close_at' => null, // da impostare con l'orario della partita inaugurale (24 giugno 2027)
        ]);

        $placeholder = [null, null, null, null];
        $this->createGroups($tournament, array_fill_keys(range('A', 'H'), $placeholder));

        $this->createBracket($tournament, [
            'R16-1' => [Stage::RoundOf16, '1A', '2C'],
            'R16-2' => [Stage::RoundOf16, '1C', '2A'],
            'R16-3' => [Stage::RoundOf16, '1E', '2G'],
            'R16-4' => [Stage::RoundOf16, '1G', '2E'],
            'R16-5' => [Stage::RoundOf16, '1B', '2D'],
            'R16-6' => [Stage::RoundOf16, '1D', '2B'],
            'R16-7' => [Stage::RoundOf16, '1F', '2H'],
            'R16-8' => [Stage::RoundOf16, '1H', '2F'],
            'QF-1' => [Stage::QuarterFinal, 'W:R16-1', 'W:R16-3'],
            'QF-2' => [Stage::QuarterFinal, 'W:R16-2', 'W:R16-4'],
            'QF-3' => [Stage::QuarterFinal, 'W:R16-5', 'W:R16-7'],
            'QF-4' => [Stage::QuarterFinal, 'W:R16-6', 'W:R16-8'],
            'SF-1' => [Stage::SemiFinal, 'W:QF-1', 'W:QF-2'],
            'SF-2' => [Stage::SemiFinal, 'W:QF-3', 'W:QF-4'],
            'TP' => [Stage::ThirdPlace, 'L:SF-1', 'L:SF-2'],
            'F' => [Stage::Final, 'W:SF-1', 'W:SF-2'],
        ]);
    }
}
