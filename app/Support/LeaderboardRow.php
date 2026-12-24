<?php

namespace App\Support;

use App\Models\Entry;

/** Una riga della classifica: la schedina, la sua posizione e i suoi punti. */
class LeaderboardRow
{
    public function __construct(
        public readonly int $position,
        public readonly Entry $entry,
        public readonly EntryScore $score,
    ) {
    }
}
