<?php

namespace Tests\Feature;

use App\Enums\Stage;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EntrySummaryTest extends TestCase
{
    use RefreshDatabase;

    private Tournament $euro;
    private User $user;
    private Entry $entry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $this->user = User::factory()->create();
        $this->entry = Entry::create([
            'user_id' => $this->user->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);
    }

    /** Pronostica tutte le partite dei gironi: vince sempre la squadra di casa 1-0, tranne $skip partite. */
    private function predictAll(int $skip = 0): void
    {
        FootballMatch::where('tournament_id', $this->euro->id)->where('stage', Stage::Group)
            ->orderBy('id')->get()->slice($skip)
            ->each(fn ($m) => $this->entry->predictions()->create(['match_id' => $m->id, 'home_goals' => 1, 'away_goals' => 0]));
    }

    private function summary(?User $as = null)
    {
        return $this->actingAs($as ?? $this->user)->get(route('entries.summary', $this->entry));
    }

    public function test_requires_login(): void
    {
        $this->get(route('entries.summary', $this->entry))->assertRedirect('/login');
    }

    public function test_other_users_cannot_see_it(): void
    {
        $this->summary(User::factory()->create())->assertForbidden();
    }

    public function test_groups_page_links_to_summary(): void
    {
        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertSee(route('entries.summary', $this->entry), false);
    }

    public function test_shows_all_groups_and_missing_warning(): void
    {
        $this->predictAll(skip: 3);

        $response = $this->summary()->assertOk()->assertSee('Mancano 3 partite');
        foreach (['A', 'B', 'C', 'D', 'E', 'F'] as $name) {
            $response->assertSee('id="girone-'.$name.'"', false);
        }
        $response->assertSee('aria-disabled="true" data-bracket-button', false);
    }

    public function test_empty_entry_warns_about_every_match(): void
    {
        $this->summary()->assertOk()->assertSee('Mancano 36 partite')->assertDontSee('data-qualified', false);
    }

    public function test_complete_entry_highlights_qualified_teams(): void
    {
        $this->predictAll();

        $response = $this->summary()->assertOk()
            ->assertDontSee('Mancano')
            ->assertSee('Gironi completi');

        // 6 gironi × 2 qualificate + 4 migliori terze = 16 squadre evidenziate.
        $this->assertSame(16, substr_count($response->getContent(), 'data-qualified '));
        $this->assertSame(4, substr_count($response->getContent(), 'data-qualified-third'));
    }

    public function test_bracket_button_disabled_until_complete(): void
    {
        $this->predictAll(skip: 1);
        $this->summary()->assertSee('Manca 1 partita')->assertSee('aria-disabled="true" data-bracket-button', false);
    }

    public function test_group_without_predictions_highlights_nobody(): void
    {
        $groupA = $this->euro->groups()->where('name', 'A')->firstOrFail();
        FootballMatch::where('group_id', '!=', $groupA->id)->where('tournament_id', $this->euro->id)
            ->where('stage', Stage::Group)->get()
            ->each(fn ($m) => $this->entry->predictions()->create(['match_id' => $m->id, 'home_goals' => 1, 'away_goals' => 0]));

        $html = $this->summary()->assertOk()->getContent();
        $a = substr($html, strpos($html, 'id="girone-A"'), strpos($html, 'id="girone-B"') - strpos($html, 'id="girone-A"'));
        $this->assertStringNotContainsString('data-qualified', $a);
        $this->assertSame(10 + 4, substr_count($html, 'data-qualified '));
    }

    public function test_groups_page_highlights_nobody_without_predictions(): void
    {
        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertOk()->assertDontSee('data-qualified', false)->assertDontSee('bg-gold text-navy">', false);
    }
}
