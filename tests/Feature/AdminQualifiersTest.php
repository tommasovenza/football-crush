<?php

namespace Tests\Feature;

use App\Enums\QualifiersStatus;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Leaderboard;
use App\Support\RealQualifiers;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FillsEntries;
use Tests\Concerns\PlaysEuro2024;
use Tests\TestCase;

/** Ottavi calcolati dai risultati veri e confermati dall'admin. */
class AdminQualifiersTest extends TestCase
{
    use FillsEntries, PlaysEuro2024, RefreshDatabase;

    private const URL = '/admin/ottavi';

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

    private function qualifiers(): RealQualifiers
    {
        return new RealQualifiers($this->euro->fresh());
    }

    private function id(string $flag): int
    {
        return Team::where('flag_code', $flag)->firstOrFail()->id;
    }

    private function match(string $slot): FootballMatch
    {
        return $this->euro->matches()->where('slot', $slot)->firstOrFail();
    }

    /** Invia le squadre calcolate, salvo quelle indicate (source => id). */
    private function confirm(array $changes = [], ?string $fingerprint = null)
    {
        $qualifiers = $this->qualifiers();
        $teams = array_map(fn ($team) => $team?->id, $qualifiers->computed);

        return $this->put(self::URL, [
            'fingerprint' => $fingerprint ?? $qualifiers->fingerprint(),
            'teams' => array_replace($teams, $changes),
        ]);
    }

    /** @return array<string, array{?string, ?string}> bandiere per slot */
    private function savedTeams(): array
    {
        return $this->euro->matches()->where('stage', 'r16')->with(['homeTeam', 'awayTeam'])->orderBy('id')->get()
            ->mapWithKeys(fn ($m) => [$m->slot => [$m->homeTeam?->flag_code, $m->awayTeam?->flag_code]])->all();
    }

    public function test_players_cannot_read_or_confirm(): void
    {
        $this->playGroups($this->euro);
        $this->actingAs(User::factory()->create());

        $this->get(self::URL)->assertForbidden();
        $this->confirm()->assertForbidden();
        $this->assertNull($this->match('R16-1')->home_team_id);
    }

    public function test_groups_must_be_complete(): void
    {
        $this->playGroups($this->euro);
        $this->match('F-6')->update(['home_goals' => null, 'away_goals' => null]);

        $this->assertSame(QualifiersStatus::Waiting, $this->qualifiers()->status);
        $this->get(self::URL)->assertOk()->assertSee('Manca 1 risultato')->assertDontSee('Conferma gli ottavi');
        $this->confirm()->assertSessionHasErrors('outdated');
        $this->assertNull($this->match('R16-1')->home_team_id);
    }

    public function test_real_results_give_the_real_round_of_16(): void
    {
        $this->playGroups($this->euro);
        $this->assertSame(QualifiersStatus::Ready, $this->qualifiers()->status);

        $this->confirm()->assertRedirect(self::URL)->assertSessionHasNoErrors();

        $this->assertSame(self::ROUND_OF_16, $this->savedTeams());
        $this->assertSame(QualifiersStatus::Confirmed, $this->qualifiers()->status);
        $this->get('/torneo')->assertSeeInOrder(['R16-2', 'Svizzera', 'Italia'], false);
    }

    public function test_computed_teams_do_not_enter_the_bracket_by_themselves(): void
    {
        $this->playGroups($this->euro);
        $this->get(self::URL)->assertOk()->assertSee('Conferma gli ottavi');

        $this->assertNull($this->match('R16-1')->home_team_id);
    }

    public function test_total_ties_are_pointed_out(): void
    {
        $this->playGroups($this->euro);

        // Danimarca e Slovenia: stessi punti, scontro diretto pari, stessi gol.
        $this->get(self::URL)->assertSee('data-doubts', false)
            ->assertSeeInOrder(['Girone C:', 'Danimarca e Slovenia'], false)
            ->assertDontSee('Migliori terze:');
    }

    public function test_admin_can_correct_a_team_without_a_permanent_warning(): void
    {
        $this->playGroups($this->euro);

        // Parità risolta al contrario: la Slovenia seconda, la Danimarca terza.
        $this->confirm(['2C' => $this->id('si'), '3ABC' => $this->id('dk')])->assertSessionHasNoErrors();

        $this->assertSame(['de', 'si'], $this->savedTeams()['R16-1']);
        $this->assertSame(['pt', 'dk'], $this->savedTeams()['R16-5']);
        $this->assertSame(QualifiersStatus::Confirmed, $this->qualifiers()->status);
        $this->get('/admin')->assertDontSee('data-qualifiers-alert', false);
    }

    public function test_wrong_choices_save_nothing(): void
    {
        $this->playGroups($this->euro);

        $this->confirm(['1A' => $this->id('it')])->assertSessionHasErrors('teams.1A');  // altro girone
        $this->confirm(['2A' => $this->id('de')])->assertSessionHasErrors('teams.2A');  // già prima
        $this->confirm(['1A' => ''])->assertSessionHasErrors('teams.1A');
        $this->confirm(['1A' => ['x']])->assertSessionHasErrors('teams.1A');
        $this->put(self::URL, ['fingerprint' => $this->qualifiers()->fingerprint()])->assertSessionHasErrors('teams');

        $this->assertNull($this->match('R16-1')->home_team_id);
        $this->assertNull($this->euro->fresh()->confirmed_qualifiers);
    }

    public function test_old_page_is_refused_if_a_group_changed(): void
    {
        $this->playGroups($this->euro);
        $old = $this->qualifiers()->fingerprint();
        $this->match('A-6')->update(['home_goals' => 1, 'away_goals' => 0]); // Scozia terza

        $this->match('A-5')->update(['home_goals' => 2, 'away_goals' => 1]); // Svizzera prima
        $this->confirm([], $old)->assertSessionHasErrors('outdated');
        $this->assertNull($this->match('R16-1')->home_team_id);
    }

    public function test_changing_a_group_warns_but_keeps_the_confirmed_teams(): void
    {
        $this->playGroups($this->euro);
        $this->confirm();

        $this->followingRedirects()
            ->put(route('admin.matches.update', $this->match('A-5')), ['home' => 2, 'away' => 1]) // Svizzera prima
            ->assertSee('data-qualifiers-after-save', false)
            ->assertSee('data-qualifiers-alert="changed"', false);

        $this->assertSame(self::ROUND_OF_16, $this->savedTeams());
        $this->get(self::URL)->assertSee('data-differs', false)->assertSee('Conferma di nuovo');

        // Riconfermare toglie l'avviso, con le squadre nuove.
        $this->confirm()->assertSessionHasNoErrors();
        $this->assertSame(['ch', 'dk'], $this->savedTeams()['R16-1']);
        $this->assertSame(QualifiersStatus::Confirmed, $this->qualifiers()->status);
    }

    public function test_a_correction_that_changes_nobody_does_not_warn(): void
    {
        $this->playGroups($this->euro);
        $this->confirm();
        $this->match('A-1')->update(['home_goals' => 6, 'away_goals' => 1]);

        $this->assertSame(QualifiersStatus::Confirmed, $this->qualifiers()->status);
    }

    public function test_removing_a_group_result_warns(): void
    {
        $this->playGroups($this->euro);
        $this->confirm();
        $this->match('A-1')->update(['home_goals' => null, 'away_goals' => null]);

        $this->assertSame(QualifiersStatus::Changed, $this->qualifiers()->status);
        $this->get(self::URL)->assertOk()->assertSee('Manca 1 risultato')->assertDontSee('Conferma di nuovo');
    }

    public function test_teams_of_a_played_match_cannot_change(): void
    {
        $this->playGroups($this->euro);
        $this->confirm();
        $this->match('R16-1')->update(['home_goals' => 2, 'away_goals' => 0]);
        $this->match('A-5')->update(['home_goals' => 2, 'away_goals' => 1]);

        $this->confirm()->assertSessionHasErrors('teams.1A');
        $this->assertSame(self::ROUND_OF_16, $this->savedTeams());

        // Tenere le squadre confermate si può.
        $this->confirm(['1A' => $this->id('de'), '2A' => $this->id('ch')])->assertSessionHasNoErrors();
        $this->assertSame(QualifiersStatus::Confirmed, $this->qualifiers()->status);
    }

    public function test_confirmation_gives_the_arrival_points(): void
    {
        $entry = Entry::create(['user_id' => auth()->id(), 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win']);
        $this->fillEntry($entry, self::GROUP_RESULTS);
        $this->playGroups($this->euro);
        $arrivals = fn () => (new Leaderboard($this->euro->fresh()))->win->first()->score->arrivalPoints;

        $this->assertSame(0, $arrivals());
        $this->confirm();
        $this->assertSame(16 * 9, $arrivals());
    }

    public function test_page_is_missing_without_tournaments(): void
    {
        Tournament::query()->delete();

        $this->get(self::URL)->assertNotFound();
        $this->get('/admin')->assertOk();
    }
}
