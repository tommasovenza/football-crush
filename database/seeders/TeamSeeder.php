<?php

namespace Database\Seeders;

use App\Models\Team;
use Illuminate\Database\Seeder;

/**
 * Archivio delle nazionali. Per ora: le 24 degli Europei 2024 + il Brasile.
 * fifa_ranking da compilare quando serve (riserva finale negli spareggi).
 */
class TeamSeeder extends Seeder
{
    public const TEAMS = [
        // flag_code => [nome, codice FIFA]
        'de' => ['Germania', 'GER'],
        'gb-sct' => ['Scozia', 'SCO'],
        'hu' => ['Ungheria', 'HUN'],
        'ch' => ['Svizzera', 'SUI'],
        'es' => ['Spagna', 'ESP'],
        'hr' => ['Croazia', 'CRO'],
        'it' => ['Italia', 'ITA'],
        'al' => ['Albania', 'ALB'],
        'si' => ['Slovenia', 'SVN'],
        'dk' => ['Danimarca', 'DEN'],
        'rs' => ['Serbia', 'SRB'],
        'gb-eng' => ['Inghilterra', 'ENG'],
        'pl' => ['Polonia', 'POL'],
        'nl' => ['Olanda', 'NED'],
        'at' => ['Austria', 'AUT'],
        'fr' => ['Francia', 'FRA'],
        'be' => ['Belgio', 'BEL'],
        'sk' => ['Slovacchia', 'SVK'],
        'ro' => ['Romania', 'ROU'],
        'ua' => ['Ucraina', 'UKR'],
        'tr' => ['Turchia', 'TUR'],
        'ge' => ['Georgia', 'GEO'],
        'pt' => ['Portogallo', 'POR'],
        'cz' => ['Repubblica Ceca', 'CZE'],
        'br' => ['Brasile', 'BRA'],
    ];

    public function run(): void
    {
        foreach (self::TEAMS as $flag => [$name, $fifa]) {
            Team::updateOrCreate(['flag_code' => $flag], ['name' => $name, 'fifa_code' => $fifa]);
        }
    }
}
