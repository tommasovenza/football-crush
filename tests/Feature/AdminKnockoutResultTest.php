<?php

namespace Tests\Feature;

use App\Enums\DecidedIn;
use App\Models\FootballMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Support\RealQualifiers;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\PlaysEuro2024;
use Tests\TestCase;

/** Risultati del tabellone inseriti dall'admin e squadre che vanno avanti. */
class AdminKnockoutResultTest extends TestCase
{
    use PlaysEuro2024, RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        // Gli Europei non hanno la finale 3° posto, i Mondiali sì.
        $this->euro->matches()->create(['stage' => 'third', 'slot' => 'TP', 'home_source' => 'L:SF-1', 'away_source' => 'L:SF-2']);

        $this->playGroups($this->euro);
        $qualifiers = new RealQualifiers($this->euro);
        $qualifiers->confirm(array_map(fn ($team) => $team->id, $qualifiers->computed));

        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
    }

    private function match(string $slot): FootballMatch
    {
        return $this->euro->matches()->with(['homeTeam', 'awayTeam', 'winner'])->where('slot', $slot)->firstOrFail();
    }

    /** @return array{?string, ?string} */
    private function teams(string $slot): array
    {
        return [$this->match($slot)->homeTeam?->flag_code, $this->match($slot)->awayTeam?->flag_code];
    }

    private function save(string $slot, int $home, int $away, array $more = [])
    {
        $match = $this->match($slot);
        $url = route('admin.matches.show', $match);

        return $this->from($url)->put($url, [
            'home' => $home, 'away' => $away, 'home_team' => $match->home_team_id, 'away_team' => $match->away_team_id,
        ] + $more);
    }

    private function play(string ...$slots): void
    {
        foreach ($slots as $slot) {
            [$home, $away, $decidedIn, $winner] = self::KNOCKOUT_RESULTS[$slot];
            $this->save($slot, $home, $away, $decidedIn === 'penalties'
                ? ['winner' => Team::where('flag_code', $winner)->value('id')]
                : ['decided_in' => $decidedIn])->assertSessionHasNoErrors();
        }
    }

    private function remove(string $slot)
    {
        $url = route('admin.matches.show', $this->match($slot));

        return $this->from($url)->delete($url);
    }

    public function test_the_whole_real_bracket_goes_ahead_by_itself(): void
    {
        $this->play(...array_keys(self::KNOCKOUT_RESULTS));

        $this->assertSame(['es', 'de'], $this->teams('QF-1'));
        $this->assertSame(['pt', 'fr'], $this->teams('QF-2'));
        $this->assertSame(['gb-eng', 'ch'], $this->teams('QF-3'));
        $this->assertSame(['nl', 'tr'], $this->teams('QF-4'));
        $this->assertSame(['es', 'fr'], $this->teams('SF-1'));
        $this->assertSame(['gb-eng', 'nl'], $this->teams('SF-2'));
        $this->assertSame(['es', 'gb-eng'], $this->teams('F'));
        $this->assertSame(['fr', 'nl'], $this->teams('TP'));

        foreach (self::KNOCKOUT_RESULTS as $slot => [$home, $away, $decidedIn, $winner]) {
            $m = $this->match($slot);
            $this->assertSame([$home, $away, $decidedIn, $winner],
                [$m->home_goals, $m->away_goals, $m->decided_in->value, $m->winner->flag_code], $slot);
        }
    }

    public function test_winner_is_saved_in_both_finals(): void
    {
        $this->play(...array_keys(self::KNOCKOUT_RESULTS));
        $this->save('TP', 1, 1)->assertSessionHasErrors(['winner' => 'Pareggio: scegli chi vince ai rigori.']);
        $this->save('TP', 1, 1, ['winner' => $this->match('TP')->away_team_id])->assertSessionHasNoErrors();

        $this->assertSame('nl', $this->match('TP')->winner->flag_code);
        $this->assertSame('es', $this->match('F')->winner->flag_code);
    }

    public function test_the_right_choice_is_required(): void
    {
        $stranger = $this->match('R16-1')->home_team_id;

        $this->save('R16-5', 0, 0, ['decided_in' => 'regular'])->assertSessionHasErrors('winner');
        $this->save('R16-5', 0, 0, ['winner' => $stranger])->assertSessionHasErrors('winner');
        $this->save('R16-5', 1, 0)->assertSessionHasErrors('decided_in');
        $this->save('R16-5', 1, 0, ['decided_in' => 'penalties'])->assertSessionHasErrors('decided_in');

        $this->assertFalse($this->match('R16-5')->isPlayed());
        $this->assertSame([null, null], $this->teams('QF-2'));
    }

    public function test_choices_that_do_not_fit_the_goals_are_ignored(): void
    {
        $m = $this->match('R16-5');
        $this->save('R16-5', 0, 2, ['decided_in' => 'extra_time', 'winner' => $m->home_team_id])->assertSessionHasNoErrors();

        $this->assertSame($m->away_team_id, $this->match('R16-5')->winner_team_id);
        $this->assertSame(DecidedIn::ExtraTime, $this->match('R16-5')->decided_in);
    }

    public function test_correcting_the_winner_updates_the_next_round_if_not_played(): void
    {
        $this->play('R16-3', 'R16-1');
        $this->save('R16-3', 1, 4, ['decided_in' => 'regular'])->assertSessionHasNoErrors();

        $this->assertSame(['ge', 'de'], $this->teams('QF-1'));
    }

    public function test_removing_a_result_empties_the_next_round(): void
    {
        $this->play('R16-3', 'R16-1');
        $this->remove('R16-3')->assertSessionHasNoErrors();

        $m = $this->match('R16-3');
        $this->assertSame([null, null, null, null], [$m->home_goals, $m->away_goals, $m->decided_in, $m->winner_team_id]);
        $this->assertSame([null, 'de'], $this->teams('QF-1'));
        $this->assertSame(['es', 'ge'], $this->teams('R16-3'));
    }

    public function test_winner_cannot_change_if_the_next_round_is_played(): void
    {
        $this->play('R16-3', 'R16-1', 'QF-1');

        $this->save('R16-3', 1, 4, ['decided_in' => 'regular'])->assertSessionHasErrors('blocked');
        $this->remove('R16-3')->assertSessionHasErrors('blocked');
        $this->get(route('admin.matches.show', $this->match('R16-3')))->assertSee('Spagna–Germania (Quarti di finale)');
        $this->assertSame(4, $this->match('R16-3')->home_goals);
        $this->assertSame(['es', 'de'], $this->teams('QF-1'));

        // Solo i gol, con la stessa squadra che passa: si può.
        $this->save('R16-3', 3, 1, ['decided_in' => 'regular'])->assertSessionHasNoErrors();
        $this->assertSame(3, $this->match('R16-3')->home_goals);
        $this->assertSame(2, $this->match('QF-1')->home_goals);

        // Tolto il quarto, si può cambiare.
        $this->remove('QF-1')->assertSessionHasNoErrors();
        $this->save('R16-3', 1, 4, ['decided_in' => 'regular'])->assertSessionHasNoErrors();
        $this->assertSame(['ge', 'de'], $this->teams('QF-1'));
    }

    public function test_semifinal_is_blocked_by_the_third_place_match_too(): void
    {
        $this->play(...array_diff(array_keys(self::KNOCKOUT_RESULTS), ['F']));
        $this->save('TP', 1, 0, ['decided_in' => 'regular'])->assertSessionHasNoErrors();

        $this->save('SF-1', 0, 1, ['decided_in' => 'regular'])->assertSessionHasErrors('blocked');
        $this->assertSame(['es', 'gb-eng'], $this->teams('F'));
    }

    public function test_old_page_with_other_teams_is_refused(): void
    {
        $m = $this->match('R16-1');

        $this->put(route('admin.matches.update', $m), [
            'home' => 1, 'away' => 0, 'decided_in' => 'regular',
            'home_team' => $m->away_team_id, 'away_team' => $m->home_team_id,
        ])->assertSessionHasErrors('outdated');
        $this->assertFalse($this->match('R16-1')->isPlayed());
    }

    public function test_match_waiting_for_a_team_cannot_be_opened(): void
    {
        $this->play('R16-3');

        $this->get(route('admin.matches.show', $this->match('QF-1')))->assertNotFound();
    }

    public function test_form_shows_the_saved_choices(): void
    {
        $this->play('R16-5');

        $html = $this->get(route('admin.matches.show', $this->match('R16-5')))->assertOk()
            ->assertSee('Pareggio: chi passa ai rigori?')->getContent();
        $this->assertMatchesRegularExpression('/name="winner" value="'.$this->match('R16-5')->home_team_id.'"\s+checked/', $html);
    }

    public function test_tournament_page_says_who_won_on_penalties(): void
    {
        $this->play(...array_keys(self::KNOCKOUT_RESULTS));
        $html = $this->get('/torneo')->assertOk()->getContent();
        $this->assertSame(3, substr_count($html, 'data-penalties'));
        $this->assertStringContainsString('Passa ai rigori: <strong>Portogallo</strong>', $html);

        $this->save('F', 1, 1, ['winner' => $this->match('F')->away_team_id]);
        $this->get('/torneo')->assertSee('Vince ai rigori: <strong>Inghilterra</strong>', false);
    }
}
