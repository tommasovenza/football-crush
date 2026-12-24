<?php

namespace App\Support;

use App\Enums\BracketStatus;
use App\Enums\EntryType;

/**
 * Una schedina entra in classifica? Regola "Solo schedine complete" di
 * docs/regolamento.md. Guarda i pronostici come sono ora: ha senso dopo la
 * scadenza, quando non cambiano più.
 */
class EntryEligibility
{
    /** Partite senza pronostico, gironi e tabellone. */
    public readonly int $missingCount;

    /** C'è almeno una partita del tabellone con un pronostico che non vale più. */
    public readonly bool $needsRecheck;

    /** Entra nella classifica del suo tipo: principale o maglia nera. */
    public readonly bool $isRanked;

    public function __construct(EntryStandings $data, Bracket $bracket)
    {
        $matches = $bracket->matches();

        $this->missingCount = $data->missingCount()
            + $matches->filter(fn (BracketMatch $m) => ! $m->prediction)->count();

        // Dopo una partita da ricontrollare, i turni successivi restano senza squadre:
        // i pronostici salvati lì ci sono, ma non valgono nemmeno loro.
        $this->needsRecheck = $matches->contains(
            fn (BracketMatch $m) => $m->prediction && $m->status !== BracketStatus::Done
        );

        $this->isRanked = $data->isComplete()
            && $this->missingCount === 0
            && ($data->entry->type === EntryType::Win || ! $this->needsRecheck);
    }
}
