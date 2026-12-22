<?php

namespace Tests\Feature;

use App\Enums\Stage;
use App\Enums\Tiebreaker;
use App\Exceptions\TooManyEntriesException;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_euro_2024_is_seeded_with_real_groups_and_bracket(): void
    {
        $euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $this->assertSame(6, $euro->groups()->count());
        $this->assertSame(36, $euro->matches()->where('stage', Stage::Group)->count());
        $this->assertSame(15, $euro->matches()->where('stage', '!=', Stage::Group)->count());
        $this->assertSame(4, $euro->best_thirds);
        $this->assertEquals(Tiebreaker::uefa(), $euro->tiebreakers->all());

        $groupA = $euro->groups()->where('name', 'A')->firstOrFail();
        $this->assertSame(['Germania', 'Scozia', 'Ungheria', 'Svizzera'], $groupA->teams->pluck('name')->all());

        $opener = FootballMatch::where('tournament_id', $euro->id)->where('slot', 'A-1')->firstOrFail();
        $this->assertSame('Germania', $opener->homeTeam->name);
        $this->assertSame('Scozia', $opener->awayTeam->name);
    }

    public function test_euro_2024_matches_have_kickoff_and_predictions_close_at_first_kickoff(): void
    {
        $euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $this->assertSame(0, $euro->matches()->whereNull('kickoff_at')->count());
        $first = $euro->matches()->orderBy('kickoff_at')->firstOrFail();
        $this->assertSame('A-1', $first->slot);
        $this->assertTrue($first->kickoff_at->eq($euro->predictions_close_at));
        $this->assertSame('2024-07-14 19:00', $euro->matches()->where('slot', 'F')->firstOrFail()->kickoff_at->format('Y-m-d H:i'));
    }

    public function test_womens_world_cup_2027_has_placeholder_groups_and_64_matches(): void
    {
        $wwc = Tournament::where('slug', 'mondiali-femminili-2027')->firstOrFail();

        $this->assertSame(8, $wwc->groups()->count());
        $this->assertSame(64, $wwc->matches()->count());
        $this->assertSame(0, $wwc->best_thirds);
        $this->assertEquals(Tiebreaker::fifa(), $wwc->tiebreakers->all());
        $this->assertSame(0, $wwc->matches()->whereNotNull('home_team_id')->count());
        $this->assertTrue($wwc->matches()->where('stage', Stage::ThirdPlace)->exists());
    }

    public function test_a_user_can_have_at_most_two_entries_per_tournament(): void
    {
        $user = User::factory()->create();
        $wwc = Tournament::where('slug', 'mondiali-femminili-2027')->firstOrFail();
        $euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $user->entries()->create(['tournament_id' => $wwc->id, 'name' => 'Prudente', 'type' => 'win']);
        $user->entries()->create(['tournament_id' => $wwc->id, 'name' => 'Maglia nera', 'type' => 'lose']);

        // Un altro torneo ha il suo limite
        $user->entries()->create(['tournament_id' => $euro->id, 'name' => 'Prova', 'type' => 'win']);

        $this->expectException(TooManyEntriesException::class);
        $user->entries()->create(['tournament_id' => $wwc->id, 'name' => 'Rischio', 'type' => 'win']);
    }

    public function test_entry_name_is_unique_within_a_tournament(): void
    {
        $wwc = Tournament::where('slug', 'mondiali-femminili-2027')->firstOrFail();
        [$a, $b] = User::factory()->count(2)->create();

        $a->entries()->create(['tournament_id' => $wwc->id, 'name' => 'Tommino', 'type' => 'win']);

        $this->expectException(QueryException::class);
        $b->entries()->create(['tournament_id' => $wwc->id, 'name' => 'Tommino', 'type' => 'win']);
    }

    public function test_prediction_belongs_to_entry_and_match(): void
    {
        $wwc = Tournament::where('slug', 'mondiali-femminili-2027')->firstOrFail();
        $entry = Entry::create([
            'user_id' => User::factory()->create()->id,
            'tournament_id' => $wwc->id,
            'name' => 'Prova',
            'type' => 'win',
        ]);
        $match = $wwc->matches()->where('slot', 'F')->firstOrFail();

        $prediction = $entry->predictions()->create(['match_id' => $match->id, 'home_goals' => 2, 'away_goals' => 1]);

        $this->assertTrue($prediction->match->is($match));
        $this->assertSame(Stage::Final, $prediction->match->stage);
        $this->assertSame(4, $prediction->match->stage->multiplier());
    }
}
