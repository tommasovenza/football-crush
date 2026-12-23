<?php

namespace Tests\Unit;

use App\Enums\EntryType;
use PHPUnit\Framework\TestCase;

/** Ordine delle due classifiche e spareggi: sezione "Schedine" di docs/regolamento.md. */
class EntryTypeTest extends TestCase
{
    /** Nomi in ordine di classifica. Ogni schedina: punti, risultati esatti, esiti. */
    private function ranking(EntryType $type, array $entries): array
    {
        uasort($entries, fn ($a, $b) => $type->rankingKey(...$a) <=> $type->rankingKey(...$b));

        return array_keys($entries);
    }

    public function test_main_ranking_more_points_then_more_exact_results(): void
    {
        $this->assertSame(['Primo', 'Secondo', 'Terzo'], $this->ranking(EntryType::Win, [
            'Terzo' => [200, 3, 30],
            'Secondo' => [200, 5, 10],
            'Primo' => [201, 0, 0],
        ]));
    }

    public function test_black_jersey_fewer_points_then_fewer_outcomes(): void
    {
        $this->assertSame(['Primo', 'Secondo', 'Terzo'], $this->ranking(EntryType::Lose, [
            'Terzo' => [100, 0, 8],
            'Secondo' => [100, 4, 5],
            'Primo' => [99, 9, 20],
        ]));
    }

    public function test_each_ranking_ignores_the_tiebreaker_of_the_other(): void
    {
        $this->assertSame(EntryType::Win->rankingKey(100, 2, 5), EntryType::Win->rankingKey(100, 2, 9));
        $this->assertSame(EntryType::Lose->rankingKey(100, 2, 5), EntryType::Lose->rankingKey(100, 7, 5));
    }
}
