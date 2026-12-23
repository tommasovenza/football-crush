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

class EntryBracketTest extends TestCase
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

    /**
     * Tutte 0-0: senza ranking FIFA le classifiche vanno in ordine alfabetico.
     * Terze: Italia (B), Olanda (D), Repubblica Ceca (F), Serbia (C) passano;
     * Slovacchia (E) e Svizzera (A) no. Combinazione BCDF della tabella UEFA.
     */
    private function predictAllDraws(int $skip = 0): void
    {
        FootballMatch::where('tournament_id', $this->euro->id)->where('stage', Stage::Group)
            ->orderBy('id')->get()->slice($skip)
            ->each(fn ($m) => $this->entry->predictions()->create(['match_id' => $m->id, 'home_goals' => 0, 'away_goals' => 0]));
    }

    private function bracket(?User $as = null)
    {
        return $this->actingAs($as ?? $this->user)->get(route('entries.bracket', $this->entry));
    }

    /** Testo di una partita degli ottavi, senza spazi superflui. */
    private function r16(string $html, string $slot): string
    {
        $start = strpos($html, 'data-slot="'.$slot.'"');
        $chunk = substr($html, $start, strpos($html, '</li>', $start) - $start);

        return trim(preg_replace('/\s+/', ' ', strip_tags('<x '.$chunk)));
    }

    public function test_requires_login_and_ownership(): void
    {
        $this->get(route('entries.bracket', $this->entry))->assertRedirect('/login');
        $this->bracket(User::factory()->create())->assertForbidden();
    }

    public function test_incomplete_entry_is_sent_back_to_summary(): void
    {
        $this->predictAllDraws(skip: 1);

        $this->bracket()->assertRedirect(route('entries.summary', $this->entry));
    }

    public function test_summary_button_links_to_bracket_when_complete(): void
    {
        $this->predictAllDraws();

        $this->actingAs($this->user)->get(route('entries.summary', $this->entry))
            ->assertSee(route('entries.bracket', $this->entry), false)
            ->assertDontSee('aria-disabled="true" data-bracket-button', false);
    }

    public function test_round_of_16_is_built_from_the_entry_standings(): void
    {
        $this->predictAllDraws();

        $html = $this->bracket()->assertOk()->assertSee('Ottavi')->getContent();

        $this->assertSame(8, substr_count($html, 'data-slot="R16-'));

        $expected = [
            'R16-1' => ['Germania', 'Inghilterra'],      // 1A - 2C
            'R16-2' => ['Scozia', 'Croazia'],            // 2A - 2B
            'R16-3' => ['Albania', 'Repubblica Ceca'],   // 1B - 3F
            'R16-4' => ['Danimarca', 'Olanda'],          // 1C - 3D
            'R16-5' => ['Georgia', 'Italia'],            // 1F - 3B
            'R16-6' => ['Francia', 'Romania'],           // 2D - 2E
            'R16-7' => ['Belgio', 'Serbia'],             // 1E - 3C
            'R16-8' => ['Austria', 'Portogallo'],        // 1D - 2F
        ];

        foreach ($expected as $slot => [$home, $away]) {
            $text = $this->r16($html, $slot);
            $this->assertStringContainsString($home, $text, $slot);
            $this->assertStringContainsString($away, $text, $slot);
            $this->assertLessThan(strpos($text, $away), strpos($text, $home), $slot);
        }

        $this->assertStringNotContainsString('Svizzera', $html);
        $this->assertStringNotContainsString('Slovacchia', $html);
    }
}
