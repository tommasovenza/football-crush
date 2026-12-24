<?php

namespace Tests\Feature;

use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/** Elenco delle partite nell'area admin. */
class AdminMatchListTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();
        $this->actingAs($user);
    }

    private function euro(): Tournament
    {
        $this->seed(DatabaseSeeder::class);

        return Tournament::where('slug', 'europei-2024')->firstOrFail();
    }

    public function test_players_get_an_error(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/partite')->assertForbidden();
    }

    public function test_matches_are_split_by_group_and_round(): void
    {
        $this->euro();
        $this->actingAsAdmin();

        $html = $this->get('/admin/partite')->assertOk()
            ->assertSeeInOrder(['id="girone-A"', 'data-slot="A-1"', 'id="girone-F"', 'data-slot="F-6"',
                'id="ottavi"', 'data-slot="R16-1"', 'id="quarti"', 'id="semifinali"', 'id="finali"', 'data-slot="F"'], false)
            ->getContent();

        $this->assertSame(51, substr_count($html, 'data-slot='));
    }

    public function test_only_started_matches_without_result_are_highlighted(): void
    {
        $euro = $this->euro();
        $this->actingAsAdmin();
        $this->travelTo('2024-06-15 17:00:00'); // iniziate A-1, A-2 e B-1

        $this->get('/admin/partite')->assertSee('3 risultati da inserire');

        $euro->matches()->where('slot', 'A-1')->update(['home_goals' => 5, 'away_goals' => 1]);

        $html = $this->get('/admin/partite')->assertSee('2 risultati da inserire')->getContent();
        $this->assertSame(2, substr_count($html, 'data-needs-result'));
    }

    public function test_knockout_match_needs_a_result_only_with_both_teams(): void
    {
        $euro = $this->euro();
        $match = $euro->matches()->where('slot', 'R16-1')->firstOrFail();
        [$home, $away] = $euro->groups()->firstOrFail()->teams->pluck('id')->all();
        $this->assertFalse($match->needsResult());

        $match->update(['home_team_id' => $home]);
        $this->assertFalse($match->needsResult());

        $match->update(['away_team_id' => $away]);
        $this->assertTrue($match->needsResult());
    }

    public function test_query_count_does_not_grow_with_matches(): void
    {
        $this->euro();
        $this->actingAsAdmin();

        DB::enableQueryLog();
        $this->get('/admin/partite')->assertOk();
        $this->assertLessThanOrEqual(15, count(DB::getQueryLog()));
    }

    public function test_page_works_without_tournaments(): void
    {
        $this->actingAsAdmin();
        $this->get('/admin/partite')->assertOk()->assertSee('Nessuna partita in programma.');
    }
}
