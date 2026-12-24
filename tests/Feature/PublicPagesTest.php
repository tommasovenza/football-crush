<?php

namespace Tests\Feature;

use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    // --- Regole ---

    public function test_rules_page_is_public(): void
    {
        $this->get('/regole')
            ->assertOk()
            ->assertSee('Come si gioca')
            ->assertSee('Risultato esatto')
            ->assertSee('maglia nera')
            ->assertSee('54 punti', false);
    }

    public function test_rules_page_explains_matches_to_recheck(): void
    {
        $this->get('/regole')
            ->assertSee('Partite da ricontrollare')
            ->assertSee('vale come non compilata');
    }

    public function test_old_rules_url_redirects(): void
    {
        $this->get('/rules')->assertRedirect('/regole');
    }

    public function test_rules_page_shows_the_active_tournament_format(): void
    {
        $euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $this->get('/regole')
            ->assertSee($euro->name)
            ->assertSeeInOrder(['Gironi', '6', 'Passano per girone', '2', 'Migliori terze', '4']);
    }

    public function test_rules_page_works_without_tournaments(): void
    {
        Tournament::query()->delete();

        $this->get('/regole')->assertOk()->assertDontSee('il formato');
    }

    // --- Torneo ---

    private function euro(): Tournament
    {
        return Tournament::where('slug', 'europei-2024')->firstOrFail();
    }

    public function test_tournament_page_is_public_with_groups_teams_and_flags(): void
    {
        $this->get('/torneo')
            ->assertOk()
            ->assertSee('Europei')
            ->assertSee('Girone')
            ->assertSee('id="girone-F"', false)
            ->assertSee('Germania')
            ->assertSee('fi fi-de', false)
            ->assertSee('Ottavi di finale');
    }

    public function test_tournament_groups_are_in_a_slider_with_letter_buttons_and_arrows(): void
    {
        $this->get('/torneo')
            ->assertSee('data-group-slider', false)
            ->assertSee('data-slide-to="5"', false)
            ->assertSeeInOrder(['Girone <span class="text-gold">B', '&lsaquo; Girone A', 'Girone C &rsaquo;'], false)
            ->assertSee('href="#fase-finale"', false);
    }

    public function test_tournament_page_shows_kickoff_in_italian_time(): void
    {
        // Partita inaugurale: 14 giugno 2024 alle 21:00 in Germania, stessa ora in Italia.
        $this->get('/torneo')->assertSee('ven 14 giu · 21:00');
    }

    public function test_tournament_page_shows_real_results_and_standings(): void
    {
        $opening = FootballMatch::where('tournament_id', $this->euro()->id)->where('slot', 'A-1')->firstOrFail();
        $opening->update(['home_goals' => 5, 'away_goals' => 1]);

        $response = $this->get('/torneo')->assertOk();
        $response->assertSee('5–1');

        // Germania prima nella classifica del girone A con 3 punti e +4.
        $html = $response->getContent();
        $groupA = substr($html, strpos($html, 'id="girone-A"'), strpos($html, 'id="girone-B"') - strpos($html, 'id="girone-A"'));
        $standings = substr($groupA, strpos($groupA, 'Classifica'));
        $this->assertMatchesRegularExpression('/Germania.*?\+4.*?>\s*3\s*</s', $standings);
        $this->assertLessThan(strpos($standings, 'Svizzera'), strpos($standings, 'Germania'));
    }

    public function test_unplayed_matches_show_no_score(): void
    {
        $this->get('/torneo')->assertDontSee('data-score', false);
    }

    public function test_tournament_page_works_without_tournaments(): void
    {
        Tournament::query()->delete();

        $this->get('/torneo')->assertOk()->assertSee('Nessun torneo in programma');
    }

    // --- Menu, logo e landing ---

    public function test_guests_see_tournament_and_rules_but_not_entries_links(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(route('tournament'), false)
            ->assertSee(route('rules'), false)
            ->assertSee('images/logo.png', false)
            ->assertDontSee('I miei pronostici')
            ->assertDontSee('Crea pronostico');
    }

    public function test_logged_users_see_entries_links(): void
    {
        $this->actingAs(User::factory()->create())->get('/landing-page')
            ->assertOk()
            ->assertSee('I miei pronostici')
            ->assertSee('Crea pronostico')
            ->assertSee(route('entries.create'), false)
            ->assertSee(route('tournament'), false);
    }

    public function test_ball_icon_is_in_the_header_of_every_page(): void
    {
        foreach (['/', '/regole', '/torneo', '/login', '/register'] as $url) {
            $this->get($url)->assertOk()->assertSee('class="site-header', false)->assertSee('images/logo-testata.png', false);
        }
    }

    public function test_old_scoreboard_page_is_gone(): void
    {
        $this->get('/scoreboard')->assertNotFound();
    }

    public function test_footer_is_on_every_page(): void
    {
        foreach (['/', '/regole', '/torneo', '/classifica', '/login', '/register', '/forget-password', '/reset-password/abc'] as $url) {
            $this->get($url)->assertOk()
                ->assertSeeText('Fatto con ⚽ da Tommaso Venza')
                ->assertSee('href="https://tommasovenza.com" target="_blank" rel="noopener"', false);
        }
    }

    public function test_message_banner_is_ready_for_the_script(): void
    {
        $this->withSession(['message' => 'Accesso effettuato'])->get('/')
            ->assertSee('data-banner', false)->assertSee('Accesso effettuato')->assertDontSee('x-data', false);
    }

    public function test_full_logo_only_on_the_landing_page(): void
    {
        $this->get('/')->assertSee('images/logo.png', false);
        foreach (['/regole', '/torneo', '/login'] as $url) {
            $this->get($url)->assertDontSee('images/logo.png', false);
        }
    }
}
