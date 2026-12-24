<?php

namespace App\Support;

use App\Enums\EntryType;
use App\Models\Entry;
use App\Models\Tournament;
use Illuminate\Support\Collection;

/**
 * Le due classifiche di un torneo: principale (schedine per vincere) e maglia
 * nera (schedine per perdere). Ci sono solo le schedine ammesse da
 * EntryEligibility, nell'ordine di EntryType::rankingKey().
 *
 * Calcola tutto al volo e non salva niente. Non controlla la scadenza: prima,
 * le schedine possono ancora cambiare e la classifica non va mostrata.
 */
class Leaderboard
{
    /** @var Collection<int, LeaderboardRow> classifica principale */
    public readonly Collection $win;

    /** @var Collection<int, LeaderboardRow> maglia nera */
    public readonly Collection $lose;

    public function __construct(Tournament $tournament)
    {
        $scored = $tournament->entries()->get()
            ->map(fn (Entry $entry) => $this->score($entry->setRelation('tournament', $tournament)))
            ->filter();

        $this->win = $this->rank($scored, EntryType::Win);
        $this->lose = $this->rank($scored, EntryType::Lose);
    }

    /** @return ?array{entry: Entry, score: EntryScore, key: array{int, int}} null se la schedina non entra in classifica */
    private function score(Entry $entry): ?array
    {
        $data = new EntryStandings($entry);
        $bracket = new Bracket($data);

        if (! (new EntryEligibility($data, $bracket))->isRanked) {
            return null;
        }

        $score = new EntryScore($data, $bracket);

        return [
            'entry' => $entry,
            'score' => $score,
            'key' => $entry->type->rankingKey($score->points, $score->exactCount, $score->outcomesCount),
        ];
    }

    /**
     * A pari merito la posizione è la stessa e le successive si saltano (1, 2, 2, 4).
     * L'ordine alfabetico tra pari merito serve solo a mostrarle sempre uguali.
     *
     * @return Collection<int, LeaderboardRow>
     */
    private function rank(Collection $scored, EntryType $type): Collection
    {
        $sorted = $scored
            ->filter(fn (array $row) => $row['entry']->type === $type)
            ->sort(fn (array $a, array $b) => $a['key'] <=> $b['key']
                ?: strcasecmp($a['entry']->name, $b['entry']->name))
            ->values();

        $position = 0;
        $previousKey = null;

        return $sorted->map(function (array $row, int $i) use (&$position, &$previousKey) {
            if ($row['key'] !== $previousKey) {
                $position = $i + 1;
                $previousKey = $row['key'];
            }

            return new LeaderboardRow($position, $row['entry'], $row['score']);
        });
    }
}
