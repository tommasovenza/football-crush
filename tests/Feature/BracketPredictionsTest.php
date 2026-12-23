<?php

namespace Tests\Feature;

use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Prediction;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Bracket;
use App\Support\BracketMatch;
use App\Support\EntryStandings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Salvataggio dei turni del tabellone. */
class BracketPredictionsTest extends TestCase
{
    use RefreshDatabase;

    private Tournament $euro;
    private User $user;
    private Entry $entry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['football.ignore_deadline' => false]);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $this->euro->update(['predictions_close_at' => now()->addMonth()]);
        $this->user = User::factory()->create();
        $this->entry = Entry::create([
            'user_id' => $this->user->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);

        // Tutte 0-0: R16-1 è Germania - Inghilterra (vedi EntryBracketTest).
        $this->euro->matches()->where('stage', Stage::Group)->get()
            ->each(fn ($m) => $this->entry->predictions()->create(['match_id' => $m->id, 'home_goals' => 0, 'away_goals' => 0]));
    }

    private function slot(string $slot): BracketMatch
    {
        return (new Bracket(new EntryStandings($this->entry->fresh('tournament'))))->match($slot);
    }

    private function saved(string $slot): ?Prediction
    {
        return $this->slot($slot)->prediction;
    }

    /** Una riga del form, con le squadre che risultano ora. */
    private function row(string $slot, mixed $home, mixed $away, array $extra = []): array
    {
        $m = $this->slot($slot);

        return [$m->match->id => $extra + [
            'home' => $home, 'away' => $away, 'home_team' => $m->home?->id, 'away_team' => $m->away?->id,
        ]];
    }

    private function save(string $round, array $predictions, ?User $as = null)
    {
        return $this->actingAs($as ?? $this->user)
            ->post("/pronostici/{$this->entry->id}/tabellone/$round", ['predictions' => $predictions]);
    }

    /** Vittoria 1-0 nei 90' della squadra di casa in tutte le partite indicate. */
    private function homeWins(string ...$slots): array
    {
        return array_replace(...array_map(fn ($s) => $this->row($s, 1, 0, ['decided_in' => 'regular']), $slots));
    }

    private function errorKey(string $slot, string $field): string
    {
        return "predictions.{$this->slot($slot)->match->id}.$field";
    }

    /** Il girone A cambia: la Svizzera arriva prima e R16-1 diventa Svizzera - Inghilterra. */
    private function changeGroupA(): void
    {
        $this->euro->groups()->where('name', 'A')->first()->matches()->with(['homeTeam', 'awayTeam'])->get()
            ->each(fn ($m) => $this->entry->predictions()->where('match_id', $m->id)->update([
                'home_goals' => (int) ($m->homeTeam->name === 'Svizzera'),
                'away_goals' => (int) ($m->awayTeam->name === 'Svizzera'),
            ]));
    }

    // --- Permessi e scadenza ---

    public function test_requires_login_ownership_and_a_valid_round(): void
    {
        $this->post("/pronostici/{$this->entry->id}/tabellone/ottavi")->assertRedirect('/login');
        $this->save('ottavi', $this->homeWins('R16-1'), User::factory()->create())->assertForbidden();
        $this->save('trentaduesimi', [])->assertNotFound();

        $this->assertNull($this->saved('R16-1'));
    }

    public function test_after_the_deadline_saving_is_refused(): void
    {
        $rows = $this->homeWins('R16-1');
        $this->euro->update(['predictions_close_at' => now()->subMinute()]);

        $this->save('ottavi', $rows)
            ->assertRedirect(route('entries.bracket', $this->entry).'#ottavi')
            ->assertSessionHasErrorsIn('round_ottavi', 'locked');

        $this->assertNull($this->saved('R16-1'));
    }

    public function test_incomplete_groups_are_sent_back_to_summary(): void
    {
        $rows = $this->homeWins('R16-1');
        $this->entry->predictions()->first()->delete();

        $this->save('ottavi', $rows)->assertRedirect(route('entries.summary', $this->entry));
        $this->assertNull($this->saved('R16-1'));
    }

    // --- Salvataggio ---

    public function test_saves_teams_winner_and_how_it_ends(): void
    {
        $this->save('ottavi', array_replace(
            $this->row('R16-1', 2, 1, ['decided_in' => 'regular']),
            $this->row('R16-2', 0, 1, ['decided_in' => 'extra_time']),
            $this->row('R16-3', 1, 1, ['winner' => $this->slot('R16-3')->away->id]),
        ))
            ->assertRedirect(route('entries.bracket', $this->entry).'#ottavi')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('saved_round', 'ottavi');

        $p = $this->saved('R16-1');
        $this->assertSame([2, 1], [$p->home_goals, $p->away_goals]);
        $this->assertSame(['Germania', 'Inghilterra'], [$p->homeTeam->name, $p->awayTeam->name]);
        $this->assertSame(['Germania', DecidedIn::Regular], [$p->winner->name, $p->decided_in]);

        $p = $this->saved('R16-2');
        $this->assertSame(['Croazia', DecidedIn::ExtraTime], [$p->winner->name, $p->decided_in]);

        $p = $this->saved('R16-3');
        $this->assertSame(['Repubblica Ceca', DecidedIn::Penalties], [$p->winner->name, $p->decided_in]);
        $this->assertNull($this->saved('R16-4'));
    }

    public function test_the_whole_bracket_can_be_filled_round_by_round(): void
    {
        FootballMatch::create([
            'tournament_id' => $this->euro->id, 'stage' => Stage::ThirdPlace, 'slot' => 'TP',
            'home_source' => 'L:SF-1', 'away_source' => 'L:SF-2',
        ]);

        $this->save('ottavi', $this->homeWins('R16-1', 'R16-2', 'R16-3', 'R16-4', 'R16-5', 'R16-6', 'R16-7', 'R16-8'));
        $this->save('quarti', $this->homeWins('QF-1', 'QF-2', 'QF-3', 'QF-4'));
        $this->save('semifinali', $this->homeWins('SF-1', 'SF-2'));
        $this->save('finali', $this->homeWins('TP', 'F'))->assertSessionHasNoErrors();

        $this->assertSame('Albania', $this->saved('F')->winner->name);
        $this->assertSame('Georgia', $this->saved('TP')->winner->name);
        $this->assertSame(36 + 16, $this->entry->predictions()->count());
    }

    public function test_the_choice_that_does_not_match_the_score_is_ignored(): void
    {
        $away = $this->slot('R16-1')->away->id;
        $this->save('ottavi', array_replace(
            $this->row('R16-1', 1, 0, ['decided_in' => 'regular', 'winner' => $away]),
            $this->row('R16-2', 1, 1, ['decided_in' => 'regular', 'winner' => $this->slot('R16-2')->home->id]),
        ))->assertSessionHasNoErrors();

        $this->assertSame('Germania', $this->saved('R16-1')->winner->name);
        $this->assertSame(DecidedIn::Penalties, $this->saved('R16-2')->decided_in);
    }

    public function test_saving_again_updates_and_empty_fields_remove_the_prediction(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1', 'R16-2'));
        $this->save('ottavi', array_replace(
            $this->row('R16-1', 0, 3, ['decided_in' => 'extra_time']),
            $this->row('R16-2', null, null),
        ))->assertSessionHasNoErrors();

        $this->assertSame('Inghilterra', $this->saved('R16-1')->winner->name);
        $this->assertNull($this->saved('R16-2'));
        $this->assertSame(37, $this->entry->predictions()->count());
    }

    // --- Errori ---

    public function test_a_draw_needs_one_of_the_two_teams(): void
    {
        foreach ([null, 'x', ['x'], $this->slot('R16-2')->home->id] as $winner) {
            $this->save('ottavi', $this->row('R16-1', 1, 1, ['winner' => $winner]))
                ->assertSessionHasErrorsIn('round_ottavi', $this->errorKey('R16-1', 'winner'));
        }
        $this->assertNull($this->saved('R16-1'));
    }

    public function test_a_win_needs_90_minutes_or_extra_time(): void
    {
        foreach ([null, 'penalties', 'x', ['regular']] as $decidedIn) {
            $this->save('ottavi', $this->row('R16-1', 1, 0, ['decided_in' => $decidedIn]))
                ->assertSessionHasErrorsIn('round_ottavi', $this->errorKey('R16-1', 'decided_in'));
        }
        $this->assertNull($this->saved('R16-1'));
    }

    public function test_goals_are_checked_like_in_the_groups(): void
    {
        foreach ([[21, 0, 'home'], ['due', 0, 'home'], [1, null, 'away']] as [$home, $away, $field]) {
            $this->save('ottavi', $this->row('R16-1', $home, $away, ['decided_in' => 'regular']))
                ->assertSessionHasErrorsIn('round_ottavi', $this->errorKey('R16-1', $field));
        }
    }

    public function test_one_error_saves_nothing_of_the_round(): void
    {
        $this->save('ottavi', array_replace($this->homeWins('R16-1'), $this->row('R16-2', 1, 1)));

        $this->assertNull($this->saved('R16-1'));
    }

    public function test_malformed_input_does_not_crash(): void
    {
        $id = $this->slot('R16-1')->match->id;

        $this->save('ottavi', [$id => 'x'])->assertRedirect();
        $this->save('ottavi', $this->row('R16-1', ['x'], 0))->assertRedirect();
        $this->actingAs($this->user)
            ->post(route('entries.bracket.save', [$this->entry, 'ottavi']), ['predictions' => 'x'])->assertRedirect();

        $this->assertNull($this->saved('R16-1'));
    }

    // --- Squadre cambiate ---

    public function test_a_page_with_old_teams_is_refused(): void
    {
        $rows = $this->homeWins('R16-1', 'R16-3');
        $this->changeGroupA();

        $this->save('ottavi', $rows)->assertSessionHasErrorsIn('round_ottavi', 'outdated');

        $this->assertNull($this->saved('R16-1'));
        $this->assertNull($this->saved('R16-3'));
    }

    public function test_a_match_without_teams_cannot_be_saved(): void
    {
        $this->save('quarti', $this->row('QF-1', 1, 0, ['decided_in' => 'regular']))
            ->assertSessionHasErrorsIn('round_quarti', 'outdated');

        $this->assertNull($this->saved('QF-1'));
    }

    public function test_matches_of_other_rounds_are_ignored(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1', 'R16-3'));

        $this->save('ottavi', $this->homeWins('R16-2', 'QF-1'))->assertSessionHasNoErrors();

        $this->assertNotNull($this->saved('R16-2'));
        $this->assertNull($this->saved('QF-1'));
    }

    public function test_stale_match_left_empty_keeps_the_old_prediction(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1'));
        $this->changeGroupA();

        $this->save('ottavi', array_replace($this->row('R16-1', null, null), $this->homeWins('R16-3')));
        $this->assertSame('Germania', $this->saved('R16-1')->winner->name);

        $this->save('ottavi', $this->homeWins('R16-1'));
        $this->assertSame('Svizzera', $this->saved('R16-1')->winner->name);
    }

    // --- Pagina ---

    private function page()
    {
        return $this->actingAs($this->user)->get(route('entries.bracket', $this->entry));
    }

    /** HTML di una partita. */
    private function matchHtml(string $html, string $slot): string
    {
        $start = strpos($html, 'data-slot="'.$slot.'"');

        return substr($html, $start, strpos($html, '</li>', $start) - $start);
    }

    public function test_page_has_the_rounds_slider_and_waiting_matches_have_no_fields(): void
    {
        $html = $this->page()->assertOk()
            ->assertSeeInOrder(['data-slide-to="0"', 'data-slide-to="3"'], false)
            ->assertSee('Salva Ottavi')
            ->assertDontSee('Salva Quarti')
            ->assertDontSee('data-stale-alert', false)
            ->getContent();

        $this->assertStringContainsString('data-goals="home"', $this->matchHtml($html, 'R16-1'));
        $quarter = $this->matchHtml($html, 'QF-1');
        $this->assertStringContainsString('Vincente R16-3', $quarter);
        $this->assertStringNotContainsString('<input', $quarter);
    }

    public function test_saved_prediction_is_shown_and_the_winner_reaches_the_next_round(): void
    {
        $this->save('ottavi', $this->row('R16-1', 2, 2, ['winner' => $this->slot('R16-1')->away->id]));

        $html = $this->page()->assertSee('salvato')->getContent();
        $match = $this->matchHtml($html, 'R16-1');

        $this->assertSame(2, substr_count($match, 'value="2"'));
        $this->assertMatchesRegularExpression('/data-side="away"[^>]*checked/', $match);
        $this->assertMatchesRegularExpression('/data-choice="decided_in"\s+hidden/', $match);
        $this->assertDoesNotMatchRegularExpression('/data-choice="winner"\s+hidden/', $match);
        $this->assertStringContainsString('Inghilterra', $this->matchHtml($html, 'QF-1'));
    }

    public function test_errors_are_shown_on_the_match_with_the_typed_goals(): void
    {
        $this->save('ottavi', $this->row('R16-1', 3, 3));

        $match = $this->matchHtml($this->page()->assertSee('Non è stato salvato niente')->getContent(), 'R16-1');
        $this->assertStringContainsString('scegli chi passa ai rigori', $match);
        $this->assertSame(2, substr_count($match, 'value="3"'));
    }

    public function test_stale_match_shows_the_rule_and_the_old_prediction_with_empty_fields(): void
    {
        $this->save('ottavi', $this->row('R16-1', 4, 1, ['decided_in' => 'regular']));
        $this->page(); // consuma il messaggio "salvato"
        $this->changeGroupA();

        $html = $this->page()
            ->assertSee('1 partita del tabellone da ricontrollare')
            ->assertSee('vale come non compilata')
            ->assertSee('zero punti, nei turni dopo, per le squadre che da lì sarebbero andate avanti')
            ->getContent();
        $match = $this->matchHtml($html, 'R16-1');

        $this->assertStringContainsString('Prima: Germania–Inghilterra 4-1, passava Germania', $match);
        // Solo i campi dei gol: value="4" può essere anche l'id di una squadra.
        $this->assertSame(2, preg_match_all('/name="predictions\[\d+\]\[(?:home|away)\]" value=""/', $match));
    }

    public function test_after_the_deadline_the_page_is_read_only(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1'));
        $this->euro->update(['predictions_close_at' => now()->subMinute()]);

        $html = $this->page()->assertSee('Pronostici chiusi')->assertDontSee('Salva Ottavi')->getContent();

        preg_match_all('/<input type="(?:number|radio)"[^>]*>/', $html, $inputs);
        $this->assertNotEmpty($inputs[0]);
        foreach ($inputs[0] as $input) {
            $this->assertStringContainsString('disabled', $input);
        }
    }

    public function test_complete_bracket_shows_the_champion(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1', 'R16-2', 'R16-3', 'R16-4', 'R16-5', 'R16-6', 'R16-7', 'R16-8'));
        $this->save('quarti', $this->homeWins('QF-1', 'QF-2', 'QF-3', 'QF-4'));
        $this->save('semifinali', $this->homeWins('SF-1', 'SF-2'));
        $this->save('finali', $this->homeWins('F'));

        $this->page()->assertSee('Tabellone completo')->assertSeeText('Per te vince: Albania');
    }

    // --- Avviso nei gironi e nel riepilogo ---

    public function test_groups_and_summary_warn_about_stale_matches_with_a_link(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1', 'R16-2', 'R16-3'));
        $pages = [route('entries.groups', $this->entry), route('entries.summary', $this->entry)];

        foreach ($pages as $url) {
            $this->get($url)->assertOk()->assertDontSee('data-stale-alert', false);
        }

        $this->changeGroupA(); // cambiano R16-1 e R16-2

        foreach ($pages as $url) {
            $this->get($url)->assertSee('2 partite del tabellone da ricontrollare')
                ->assertSee('vale come non compilata')
                ->assertSeeInOrder(['data-stale-alert', 'href="'.route('entries.bracket', $this->entry).'"'], false)
                ->assertDontSee('data-stale-after-save', false);
        }

        $this->euro->update(['predictions_close_at' => now()->subMinute()]);
        foreach ($pages as $url) {
            $this->get($url)->assertSee('2 partite del tabellone sono rimaste da ricontrollare');
        }
    }

    public function test_saving_a_group_that_changes_the_bracket_warns_next_to_that_group(): void
    {
        $this->save('ottavi', $this->homeWins('R16-1'));
        $group = $this->euro->groups()->where('name', 'A')->first();
        $saveGroup = fn (int $goals) => $this->actingAs($this->user)->followingRedirects()->post(
            route('entries.groups.save', [$this->entry, $group]),
            ['predictions' => $group->matches()->with(['homeTeam', 'awayTeam'])->get()->mapWithKeys(fn ($m) => [$m->id => [
                'home' => $m->homeTeam->name === 'Svizzera' ? $goals : 0,
                'away' => $m->awayTeam->name === 'Svizzera' ? $goals : 0,
            ]])->all()],
        );

        $html = $saveGroup(1)->assertOk()->getContent();
        $this->assertSame(1, substr_count($html, 'data-stale-after-save'));
        $this->assertGreaterThan(strpos($html, 'id="girone-A"'), strpos($html, 'data-stale-after-save'));
        $this->assertLessThan(strpos($html, 'id="girone-B"'), strpos($html, 'data-stale-after-save'));

        // Rimesso com'era, il tabellone torna valido e l'avviso sparisce.
        $saveGroup(0)->assertDontSee('data-stale-after-save', false)->assertDontSee('data-stale-alert', false);
    }
}
