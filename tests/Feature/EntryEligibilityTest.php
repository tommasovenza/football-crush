<?php

namespace Tests\Feature;

use App\Enums\BracketStatus;
use App\Enums\EntryType;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Bracket;
use App\Support\EntryEligibility;
use App\Support\EntryStandings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/** Regola "Solo schedine complete" di docs/regolamento.md. */
class EntryEligibilityTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private Tournament $euro;
    private Entry $entry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $this->entry = Entry::create([
            'user_id' => User::factory()->create()->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);
    }

    public static function types(): array
    {
        return ['per vincere' => [EntryType::Win], 'per perdere' => [EntryType::Lose]];
    }

    private function eligibility(EntryType $type): EntryEligibility
    {
        $this->entry->update(['type' => $type]);
        $data = new EntryStandings($this->entry->fresh('tournament'));

        return new EntryEligibility($data, new Bracket($data));
    }

    private function realMatch(string $slot): FootballMatch
    {
        return $this->euro->matches()->where('slot', $slot)->firstOrFail();
    }

    private function deletePrediction(string $slot): void
    {
        $this->assertSame(1, $this->entry->predictions()->where('match_id', $this->realMatch($slot)->id)->delete());
    }

    #[DataProvider('types')]
    public function test_complete_entry_is_ranked(EntryType $type): void
    {
        $this->fillEntry($this->entry);
        $result = $this->eligibility($type);

        $this->assertSame(0, $result->missingCount);
        $this->assertFalse($result->needsRecheck);
        $this->assertTrue($result->isRanked);
    }

    #[DataProvider('types')]
    public function test_empty_entry_is_not_ranked(EntryType $type): void
    {
        $result = $this->eligibility($type);

        $this->assertSame($this->euro->matches()->count(), $result->missingCount);
        $this->assertFalse($result->needsRecheck);
        $this->assertFalse($result->isRanked);
    }

    #[DataProvider('types')]
    public function test_one_missing_group_match_is_enough_to_be_out(EntryType $type): void
    {
        $this->fillEntry($this->entry);
        $this->deletePrediction('A-1');
        $result = $this->eligibility($type);

        $this->assertSame(1, $result->missingCount);
        $this->assertFalse($result->isRanked);
    }

    #[DataProvider('types')]
    public function test_one_missing_bracket_match_is_enough_to_be_out(EntryType $type): void
    {
        $this->fillEntry($this->entry);
        $this->deletePrediction('F');
        $result = $this->eligibility($type);

        $this->assertSame(1, $result->missingCount);
        $this->assertFalse($result->needsRecheck);
        $this->assertFalse($result->isRanked);
    }

    public function test_stale_match_keeps_win_entry_and_excludes_lose_entry(): void
    {
        $this->fillEntry($this->entry);
        $this->flipWinner($this->entry, 'SF-1');
        $this->assertSame(BracketStatus::Stale, $this->bracketOf($this->entry)->match('F')->status);

        $win = $this->eligibility(EntryType::Win);
        $this->assertSame(0, $win->missingCount);
        $this->assertTrue($win->needsRecheck);
        $this->assertTrue($win->isRanked);

        $lose = $this->eligibility(EntryType::Lose);
        $this->assertTrue($lose->needsRecheck);
        $this->assertFalse($lose->isRanked);
    }

    /** I turni dopo restano senza squadre, ma i pronostici salvati lì contano come presenti. */
    public function test_rounds_waiting_after_a_stale_match_are_not_missing(): void
    {
        $this->fillEntry($this->entry);
        $this->flipWinner($this->entry, 'R16-1');
        $this->assertSame(BracketStatus::Waiting, $this->bracketOf($this->entry)->match('F')->status);

        $win = $this->eligibility(EntryType::Win);
        $this->assertSame(0, $win->missingCount);
        $this->assertTrue($win->isRanked);
        $this->assertFalse($this->eligibility(EntryType::Lose)->isRanked);
    }

    public function test_win_entry_with_stale_and_missing_matches_is_out(): void
    {
        $this->fillEntry($this->entry);
        $this->flipWinner($this->entry, 'R16-1');
        $this->deletePrediction('F');
        $result = $this->eligibility(EntryType::Win);

        $this->assertTrue($result->needsRecheck);
        $this->assertSame(1, $result->missingCount);
        $this->assertFalse($result->isRanked);
    }

    public function test_stale_match_filled_again_brings_lose_entry_back(): void
    {
        $this->fillEntry($this->entry);
        $this->flipWinner($this->entry, 'SF-1');
        $final = $this->bracketOf($this->entry)->match('F');
        $final->prediction->update(['home_team_id' => $final->home->id, 'away_team_id' => $final->away->id, 'winner_team_id' => $final->home->id]);

        $this->assertTrue($this->eligibility(EntryType::Lose)->isRanked);
    }
}
