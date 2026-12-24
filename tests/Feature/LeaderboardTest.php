<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Leaderboard;
use App\Support\LeaderboardRow;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/**
 * Classifica principale e maglia nera. Nella realtà le sei partite del girone A
 * finiscono 2-1, quindi un pronostico vale: 2-1 = 30 punti (esatto),
 * 3-2 = 24 (esito e differenza), 4-0 = 18 (solo esito), 1-1 = 3 (gol di una squadra), 0-0 = 0.
 */
class LeaderboardTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $updated = $this->euro->matches()->whereIn('slot', ['A-1', 'A-2', 'A-3', 'A-4', 'A-5', 'A-6'])
            ->update(['home_goals' => 2, 'away_goals' => 1]);
        $this->assertSame(6, $updated);
    }

    /** Schedina completa con questi risultati nelle prime partite del girone A, 0-0 nelle altre. */
    private function entry(string $name, string $type, array $scores = [], ?User $user = null): Entry
    {
        $entry = Entry::create([
            'user_id' => ($user ?? User::factory()->create())->id,
            'tournament_id' => $this->euro->id, 'name' => $name, 'type' => $type,
        ]);
        $this->fillEntry($entry, collect($scores)->mapWithKeys(fn ($s, $i) => ['A-'.($i + 1) => $s])->all());

        return $entry;
    }

    /** @return array<int, array{int, string, int}> posizione, nome, punti */
    private function rows(Collection $board): array
    {
        return $board->map(fn (LeaderboardRow $r) => [$r->position, $r->entry->name, $r->score->points])->all();
    }

    private function board(): Leaderboard
    {
        return new Leaderboard($this->euro->fresh());
    }

    public function test_each_type_has_its_own_ranking(): void
    {
        $this->entry('Vince poco', 'win', [[1, 1]]);
        $this->entry('Vince tanto', 'win', [[2, 1]]);
        $this->entry('Perde male', 'lose', [[2, 1]]);
        $this->entry('Perde bene', 'lose', [[1, 1]]);

        $this->assertSame([[1, 'Vince tanto', 30], [2, 'Vince poco', 3]], $this->rows($this->board()->win));
        $this->assertSame([[1, 'Perde bene', 3], [2, 'Perde male', 30]], $this->rows($this->board()->lose));
    }

    public function test_win_tie_goes_to_more_exact_results(): void
    {
        $this->entry('A nessun esatto', 'win', [[3, 2], [1, 1], [1, 1]]); // 24 + 3 + 3
        $this->entry('B un esatto', 'win', [[2, 1]]);                     // 30

        $this->assertSame([[1, 'B un esatto', 30], [2, 'A nessun esatto', 30]], $this->rows($this->board()->win));
    }

    public function test_lose_tie_goes_to_fewer_outcomes(): void
    {
        $this->entry('A un esito', 'lose', [[4, 0]]);                     // 18
        $this->entry('B nessun esito', 'lose', array_fill(0, 6, [1, 1])); // 3 x 6

        $this->assertSame([[1, 'B nessun esito', 18], [2, 'A un esito', 18]], $this->rows($this->board()->lose));
    }

    public function test_equal_entries_share_the_position_and_the_next_is_skipped(): void
    {
        foreach (['win', 'lose'] as $type) {
            $this->entry("zeta $type", $type, [[3, 2]]);
            $this->entry("Alfa $type", $type, [[3, 2]]);
            $this->entry("Esatto $type", $type, [[2, 1]]);
            $this->entry("Zero $type", $type);
        }

        $this->assertSame(
            [[1, 'Esatto win', 30], [2, 'Alfa win', 24], [2, 'zeta win', 24], [4, 'Zero win', 0]],
            $this->rows($this->board()->win),
        );
        $this->assertSame(
            [[1, 'Zero lose', 0], [2, 'Alfa lose', 24], [2, 'zeta lose', 24], [4, 'Esatto lose', 30]],
            $this->rows($this->board()->lose),
        );
    }

    public function test_incomplete_entries_are_out_of_both_rankings(): void
    {
        foreach (['win', 'lose'] as $type) {
            $this->entry($type, $type)->predictions()->latest('id')->first()->delete();
        }

        $this->assertSame([], $this->rows($this->board()->win));
        $this->assertSame([], $this->rows($this->board()->lose));
    }

    public function test_entries_to_recheck_stay_in_the_main_ranking_only(): void
    {
        foreach (['win', 'lose'] as $type) {
            $this->flipWinner($this->entry($type, $type, [[2, 1]]), 'SF-1');
        }

        $this->assertSame([[1, 'win', 30]], $this->rows($this->board()->win));
        $this->assertSame([], $this->rows($this->board()->lose));
    }

    public function test_two_entries_of_the_same_player_compete_separately(): void
    {
        $user = User::factory()->create();
        $this->entry('Prima', 'win', [[2, 1]], $user);
        $this->entry('Seconda', 'win', [], $user);

        $this->assertSame([[1, 'Prima', 30], [2, 'Seconda', 0]], $this->rows($this->board()->win));
    }

    public function test_only_entries_of_the_tournament_are_ranked(): void
    {
        $this->entry('Europei', 'win');
        $other = Tournament::where('slug', '!=', 'europei-2024')->firstOrFail();

        $this->assertCount(1, $this->board()->win);
        $this->assertCount(0, (new Leaderboard($other))->win);
    }
}
