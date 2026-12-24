<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Leaderboard;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/** Risultati dei gironi inseriti, corretti e tolti dall'admin. */
class AdminGroupResultTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    private function match(string $slot): FootballMatch
    {
        return $this->euro->matches()->where('slot', $slot)->firstOrFail();
    }

    private function goals(string $slot): array
    {
        $match = $this->match($slot);

        return [$match->home_goals, $match->away_goals];
    }

    public function test_players_cannot_read_or_write(): void
    {
        $url = route('admin.matches.show', $this->match('A-1'));
        $this->actingAs(User::factory()->create());

        $this->get($url)->assertForbidden();
        $this->put($url, ['home' => 5, 'away' => 1])->assertForbidden();
        $this->delete($url)->assertForbidden();
        $this->assertSame([null, null], $this->goals('A-1'));
    }

    public function test_list_links_to_group_matches_only_when_teams_are_known(): void
    {
        $this->get(route('admin.matches.index'))
            ->assertSee('href="'.route('admin.matches.show', $this->match('A-1')).'"', false)
            ->assertDontSee('href="'.route('admin.matches.show', $this->match('R16-1')).'"', false);
    }

    public function test_result_is_saved_corrected_and_removed(): void
    {
        $match = $this->match('A-1');
        $url = route('admin.matches.show', $match);
        $list = route('admin.matches.index').'#girone-A';

        $this->get($url)->assertOk()->assertSee('Inserisci il risultato')->assertDontSee('Togli il risultato');

        $this->put($url, ['home' => '5', 'away' => '0'])->assertRedirect($list);
        $this->assertSame([5, 0], $this->goals('A-1'));
        $this->get(route('admin.matches.index'))->assertSee('Germania–Scozia 5-0: salvato');

        $this->get($url)->assertSee('Correggi il risultato')->assertSee('Togli il risultato');
        $this->put($url, ['home' => '5', 'away' => '1'])->assertRedirect($list);
        $this->assertSame([5, 1], $this->goals('A-1'));

        $this->delete($url)->assertRedirect($list);
        $this->assertSame([null, null], $this->goals('A-1'));
        $this->get(route('admin.matches.index'))->assertSee('Germania–Scozia: risultato tolto');
    }

    #[DataProvider('wrongGoals')]
    public function test_wrong_goals_are_rejected(array $input, string $field): void
    {
        $this->match('A-1')->update(['home_goals' => 5, 'away_goals' => 1]);
        $url = route('admin.matches.show', $this->match('A-1'));

        $this->from($url)->put($url, $input)->assertRedirect($url)->assertSessionHasErrors($field);
        $this->assertSame([5, 1], $this->goals('A-1'));
    }

    public static function wrongGoals(): array
    {
        return [
            'manca un gol' => [['home' => '2', 'away' => ''], 'away'],
            'tutto vuoto' => [['home' => '', 'away' => ''], 'home'],
            'negativo' => [['home' => '-1', 'away' => '0'], 'home'],
            'troppi' => [['home' => '0', 'away' => '21'], 'away'],
            'non intero' => [['home' => '1.5', 'away' => '0'], 'home'],
        ];
    }

    public function test_future_match_shows_a_warning(): void
    {
        $url = route('admin.matches.show', $this->match('A-1'));

        $this->get($url)->assertDontSee('non è ancora iniziata');
        $this->travelTo('2024-06-14 18:00:00');
        $this->get($url)->assertSee('non è ancora iniziata');
    }

    public function test_match_without_teams_cannot_have_a_result(): void
    {
        $match = Tournament::where('slug', 'mondiali-femminili-2027')->firstOrFail()->matches()->where('slot', 'A-1')->firstOrFail();

        $this->get(route('admin.matches.show', $match))->assertNotFound();
        $this->put(route('admin.matches.update', $match), ['home' => 1, 'away' => 0])->assertNotFound();
        $this->assertFalse($match->fresh()->isPlayed());
    }

    public function test_ranking_follows_every_change(): void
    {
        $entry = Entry::create(['user_id' => auth()->id(), 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win']);
        $this->fillEntry($entry, ['A-1' => [2, 1]]);
        $url = route('admin.matches.show', $this->match('A-1'));
        $points = fn () => (new Leaderboard($this->euro->fresh()))->win->first()->score->points;

        $this->assertSame(0, $points());
        $this->put($url, ['home' => 2, 'away' => 1]);
        $this->assertSame(30, $points());
        $this->put($url, ['home' => 3, 'away' => 2]);
        $this->assertSame(24, $points());
        $this->delete($url);
        $this->assertSame(0, $points());
    }
}
