<?php

namespace App\Support;

/**
 * Assegna le migliori terze agli slot del tabellone (3ADEF, 3DEF, ...).
 *
 * Europei a 24 squadre: tabella ufficiale UEFA (15 combinazioni), la stessa
 * dal 2016. Chiave: gironi delle terze qualificate in ordine alfabetico.
 * Per altri formati senza tabella: ogni slot prende la migliore terza ancora
 * libera tra i gironi ammessi.
 */
class ThirdPlaceAllocation
{
    private const EURO_SLOTS = ['3ADEF', '3DEF', '3ABCD', '3ABC'];

    /** Avversaria di 1B, 1C, 1E, 1F (nell'ordine di EURO_SLOTS). */
    private const EURO = [
        'ABCD' => 'ADBC', 'ABCE' => 'AEBC', 'ABCF' => 'AFBC', 'ABDE' => 'DEAB',
        'ABDF' => 'DFAB', 'ABEF' => 'EFBA', 'ACDE' => 'EDCA', 'ACDF' => 'FDCA',
        'ACEF' => 'EFCA', 'ADEF' => 'EFDA', 'BCDE' => 'EDBC', 'BCDF' => 'FDCB',
        'BCEF' => 'FECB', 'BDEF' => 'FEDB', 'CDEF' => 'FEDC',
    ];

    /**
     * @param  array<int, string>  $slots  source degli slot, es. ['3ADEF', '3DEF']
     * @param  array<int, string>  $qualified  gironi delle terze qualificate, dalla migliore
     * @return array<string, string|null>  slot => girone della terza
     */
    public static function allocate(array $slots, array $qualified): array
    {
        $key = collect($qualified)->sort()->implode('');

        if (count($slots) === 4 && empty(array_diff($slots, self::EURO_SLOTS)) && isset(self::EURO[$key])) {
            return array_combine(self::EURO_SLOTS, str_split(self::EURO[$key]));
        }

        $free = $qualified;
        $result = [];
        foreach ($slots as $slot) {
            $allowed = str_split(substr($slot, 1));
            $pick = collect($free)->first(fn ($g) => in_array($g, $allowed, true));
            $result[$slot] = $pick;
            $free = array_values(array_diff($free, [$pick]));
        }

        return $result;
    }
}
