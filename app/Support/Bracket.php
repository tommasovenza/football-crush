<?php

namespace App\Support;

use App\Enums\BracketRound;
use App\Enums\BracketStatus;
use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Team;
use Illuminate\Support\Collection;

/**
 * Tabellone di una schedina, dagli ottavi alla finale. Gli ottavi nascono dalle
 * classifiche dei gironi, i turni dopo dai pronostici del tabellone stesso.
 *
 * Non salva niente: a ogni lettura ricalcola le squadre e le confronta con
 * quelle dei pronostici. Una partita da ricontrollare non manda avanti nessuno.
 * Con i gironi incompleti le classifiche sono provvisorie, quindi nessuna
 * squadra entra nel tabellone.
 */
class Bracket
{
    /** @var Collection<string, FootballMatch> per slot */
    private Collection $matches;

    /** @var array<string, BracketMatch> partite già risolte, per slot */
    private array $resolved = [];

    /** @var array<string, Team|null> squadre che arrivano dai gironi, per source; vuoto con i gironi incompleti */
    private array $qualified;

    public function __construct(private EntryStandings $data)
    {
        $this->matches = $data->entry->tournament->matches()
            ->where('stage', '!=', Stage::Group)
            ->orderBy('id')
            ->get()
            ->keyBy('slot');

        $this->qualified = $data->isComplete()
            ? $data->qualified()->resolve($this->matches->flatMap(fn ($m) => [$m->home_source, $m->away_source]))
            : [];
    }

    /** @return Collection<string, BracketMatch> tutte le partite, per slot */
    public function matches(): Collection
    {
        return $this->matches->map(fn (FootballMatch $m) => $this->match($m->slot));
    }

    /** @return Collection<string, BracketMatch> partite di un turno, per slot */
    public function round(BracketRound $round): Collection
    {
        return $this->matches()->filter(fn (BracketMatch $m) => in_array($m->match->stage, $round->stages(), true));
    }

    /** Quante partite sono da ricontrollare. */
    public function staleCount(): int
    {
        return $this->matches()->filter(fn (BracketMatch $m) => $m->status === BracketStatus::Stale)->count();
    }

    public function match(string $slot): ?BracketMatch
    {
        if (! $match = $this->matches->get($slot)) {
            return null;
        }

        return $this->resolved[$slot] ??= new BracketMatch(
            $match,
            $this->resolve($match->home_source),
            $this->resolve($match->away_source),
            $this->data->predictions->get($match->id),
        );
    }

    /**
     * Squadra di un source: '1A' (posizione nel girone), '3ADEF' (migliore terza),
     * 'W:QF-1' (vincente) o 'L:SF-1' (perdente).
     */
    private function resolve(?string $source): ?Team
    {
        if (preg_match('/^([WL]):(.+)$/', $source ?? '', $m)) {
            $previous = $this->match($m[2]);

            return $m[1] === 'W' ? $previous?->winner() : $previous?->loser();
        }

        return $this->qualified[$source] ?? null;
    }
}
