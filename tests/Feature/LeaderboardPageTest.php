<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/** Pagina /classifica. L'ordine e gli spareggi sono in LeaderboardTest. */
class LeaderboardPageTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $this->euro->update(['predictions_close_at' => now()->subDay()]);
    }

    private function entry(string $name, string $type, array $groupScores = [], array $user = []): Entry
    {
        $entry = Entry::create([
            'user_id' => User::factory()->create($user)->id,
            'tournament_id' => $this->euro->id, 'name' => $name, 'type' => $type,
        ]);
        $this->fillEntry($entry, $groupScores);

        return $entry;
    }

    private function playFirstMatch(): void
    {
        $this->euro->matches()->where('slot', 'A-1')->update(['home_goals' => 2, 'away_goals' => 1]);
    }

    public function test_guests_see_both_rankings_in_order(): void
    {
        $this->playFirstMatch();
        $this->entry('Ultimo', 'win');
        $this->entry('Primo', 'win', ['A-1' => [2, 1]]);
        $this->entry('Nero', 'lose', ['A-1' => [3, 2]]);

        $this->get('/classifica')
            ->assertOk()
            ->assertSeeTextInOrder([
                'Classifica principale', 'Esatti', 'Primo', '1', '30', 'Ultimo', '0', '0',
                'Maglia nera', 'Esiti', 'Nero', '1', '24',
            ])
            ->assertDontSee('data-mine', false)
            ->assertDontSee('nessun risultato');
    }

    public function test_player_name_is_never_shown(): void
    {
        $this->entry('Il Mago', 'win', [], ['name' => 'Nome Segreto', 'email' => 'segreto@example.test']);

        $this->get('/classifica')
            ->assertSee('Il Mago')
            ->assertDontSee('Nome Segreto')
            ->assertDontSee('segreto@example.test');
    }

    public function test_only_my_entries_are_highlighted(): void
    {
        $mine = $this->entry('Il mio', 'win');
        $this->entry('Di un altro', 'win');

        $html = $this->actingAs($mine->user)->get('/classifica')->assertOk()->getContent();

        $this->assertSame(1, substr_count($html, 'data-mine'));
        $this->assertMatchesRegularExpression('/data-mine(?:(?!<\/tr>).)*Il mio/s', $html);
    }

    public function test_rankings_are_hidden_before_the_deadline(): void
    {
        $this->entry('Il Mago', 'win');
        $this->euro->update(['predictions_close_at' => now()->addYear()->setDate(2027, 6, 24)->setTime(19, 0)]);
        $this->travelTo('2027-06-01');

        $this->get('/classifica')
            ->assertOk()
            ->assertSee('La classifica parte con il torneo.')
            ->assertSee('24/06/2027 alle 21:00') // salvata in UTC
            ->assertDontSee('Il Mago')
            ->assertDontSee('Maglia nera');
    }

    public function test_rankings_are_hidden_without_a_deadline(): void
    {
        $this->entry('Il Mago', 'win');
        $this->euro->update(['predictions_close_at' => null]);

        $this->get('/classifica')->assertOk()->assertSee('data-leaderboard-closed', false)->assertDontSee('Il Mago');
    }

    public function test_page_without_ranked_entries_or_results(): void
    {
        $this->get('/classifica')
            ->assertOk()
            ->assertSee('Nessun pronostico in questa classifica.')
            ->assertSee('ancora nessun risultato');
    }

    public function test_page_works_without_tournaments(): void
    {
        Tournament::query()->delete();

        $this->get('/classifica')->assertOk()->assertSee('Nessun torneo in programma.');
    }

    public function test_menu_links_to_the_page_and_says_pronostico(): void
    {
        $this->entry('Il Mago', 'win');

        $this->get('/torneo')->assertSee('href="'.route('leaderboard').'"', false);
        $this->get('/classifica')->assertDontSee('schedin');
    }
}
