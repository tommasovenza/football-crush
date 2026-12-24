<?php

namespace Tests\Concerns;

use App\Models\Tournament;

/** Risultati veri degli Europei 2024, per slot. */
trait PlaysEuro2024
{
    private const GROUP_RESULTS = [
        'A-1' => [5, 1], 'A-2' => [1, 3], 'A-3' => [2, 0], 'A-4' => [1, 1], 'A-5' => [1, 1], 'A-6' => [0, 1],
        'B-1' => [3, 0], 'B-2' => [2, 1], 'B-3' => [1, 0], 'B-4' => [2, 2], 'B-5' => [0, 1], 'B-6' => [1, 1],
        'C-1' => [1, 1], 'C-2' => [0, 1], 'C-3' => [1, 1], 'C-4' => [1, 1], 'C-5' => [0, 0], 'C-6' => [0, 0],
        'D-1' => [1, 2], 'D-2' => [0, 1], 'D-3' => [1, 3], 'D-4' => [0, 0], 'D-5' => [1, 1], 'D-6' => [2, 3],
        'E-1' => [0, 1], 'E-2' => [3, 0], 'E-3' => [2, 0], 'E-4' => [1, 2], 'E-5' => [0, 0], 'E-6' => [1, 1],
        'F-1' => [3, 1], 'F-2' => [2, 1], 'F-3' => [0, 3], 'F-4' => [1, 1], 'F-5' => [1, 2], 'F-6' => [2, 0],
    ];

    /** Ottavi veri, casa e trasferta. */
    private const ROUND_OF_16 = [
        'R16-1' => ['de', 'dk'], 'R16-2' => ['ch', 'it'], 'R16-3' => ['es', 'ge'], 'R16-4' => ['gb-eng', 'sk'],
        'R16-5' => ['pt', 'si'], 'R16-6' => ['fr', 'be'], 'R16-7' => ['ro', 'nl'], 'R16-8' => ['at', 'tr'],
    ];

    /** Gol al 120', come finisce, chi passa. */
    private const KNOCKOUT_RESULTS = [
        'R16-1' => [2, 0, 'regular', 'de'], 'R16-2' => [2, 0, 'regular', 'ch'],
        'R16-3' => [4, 1, 'regular', 'es'], 'R16-4' => [2, 1, 'extra_time', 'gb-eng'],
        'R16-5' => [0, 0, 'penalties', 'pt'], 'R16-6' => [1, 0, 'regular', 'fr'],
        'R16-7' => [0, 3, 'regular', 'nl'], 'R16-8' => [1, 2, 'regular', 'tr'],
        'QF-1' => [2, 1, 'extra_time', 'es'], 'QF-2' => [0, 0, 'penalties', 'fr'],
        'QF-3' => [1, 1, 'penalties', 'gb-eng'], 'QF-4' => [2, 1, 'regular', 'nl'],
        'SF-1' => [2, 1, 'regular', 'es'], 'SF-2' => [2, 1, 'regular', 'gb-eng'],
        'F' => [2, 1, 'regular', 'es'],
    ];

    private function playGroups(Tournament $euro): void
    {
        foreach (self::GROUP_RESULTS as $slot => [$home, $away]) {
            $euro->matches()->where('slot', $slot)->update(['home_goals' => $home, 'away_goals' => $away]);
        }
    }
}
