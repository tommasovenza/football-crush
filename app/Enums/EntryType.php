<?php

namespace App\Enums;

enum EntryType: string
{
    case Win = 'win';    // schedina per vincere: classifica principale
    case Lose = 'lose';  // schedina per perdere: maglia nera

    /**
     * Chiave per ordinare le schedine di questa classifica, spareggio compreso:
     * viene prima la chiave più bassa (confronto con <=>). Chiavi uguali: pari merito.
     *
     * - per vincere: più punti, poi più risultati esatti;
     * - maglia nera: meno punti, poi meno esiti indovinati.
     *
     * @return array{int, int}
     */
    public function rankingKey(int $points, int $exactCount, int $outcomesCount): array
    {
        return match ($this) {
            self::Win => [-$points, -$exactCount],
            self::Lose => [$points, $outcomesCount],
        };
    }
}
