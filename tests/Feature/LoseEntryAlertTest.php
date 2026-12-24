<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/** Avviso di esclusione dalla maglia nera, punti in "I miei pronostici" e parola "pronostico" nelle pagine. */
class LoseEntryAlertTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private const AT_RISK = "Rischi l'esclusione:";
    private const EXCLUDED = 'Questo pronostico per perdere è <strong>escluso dalla maglia nera</strong>';

    private Tournament $euro;
    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        $this->euro->update(['predictions_close_at' => now()->addDay()]);
        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    private function entry(string $type, array $groupScores = [], string $name = 'Il Mago'): Entry
    {
        $entry = Entry::create(['user_id' => $this->user->id, 'tournament_id' => $this->euro->id, 'name' => $name, 'type' => $type]);
        $this->fillEntry($entry, $groupScores);

        return $entry;
    }

    /** @return array<int, string> */
    private function entryPages(Entry $entry): array
    {
        return [route('entries.groups', $entry), route('entries.summary', $entry), route('entries.bracket', $entry)];
    }

    public function test_lose_entry_to_recheck_is_warned_everywhere_before_the_deadline(): void
    {
        $entry = $this->entry('lose');
        $this->flipWinner($entry, 'SF-1');

        foreach ([route('entries.index'), ...$this->entryPages($entry)] as $url) {
            $this->get($url)->assertOk()
                ->assertSee('1 partita del tabellone da ricontrollare')
                ->assertSee(self::AT_RISK, false)
                ->assertDontSee('vale come non compilata');
        }
        $this->get(route('entries.index'))
            ->assertSeeInOrder(['data-stale-alert', 'href="'.route('entries.bracket', $entry).'"'], false);
    }

    public function test_lose_entry_to_recheck_is_told_it_is_out_after_the_deadline(): void
    {
        $entry = $this->entry('lose');
        $this->flipWinner($entry, 'SF-1');
        $this->euro->update(['predictions_close_at' => now()->subMinute()]);

        foreach ([route('entries.index'), ...$this->entryPages($entry)] as $url) {
            $this->get($url)->assertOk()->assertSee(self::EXCLUDED, false)->assertDontSee(self::AT_RISK, false);
        }
    }

    public function test_valid_lose_entry_has_no_alert(): void
    {
        $entry = $this->entry('lose');

        foreach ([route('entries.index'), ...$this->entryPages($entry)] as $url) {
            $this->get($url)->assertOk()->assertDontSee('data-stale-alert', false);
        }
    }

    public function test_win_entry_to_recheck_keeps_its_own_message(): void
    {
        $entry = $this->entry('win');
        $this->flipWinner($entry, 'SF-1');

        $this->get(route('entries.index'))->assertOk()->assertDontSee('data-stale-alert', false);
        foreach ($this->entryPages($entry) as $url) {
            $this->get($url)->assertSee('vale come non compilata')->assertDontSee(self::AT_RISK, false);
        }
    }

    public function test_saving_a_group_warns_about_the_exclusion_only_for_lose(): void
    {
        foreach (['lose' => true, 'win' => false] as $type => $warned) {
            $entry = $this->entry($type, [], $type);
            $group = $this->euro->groups()->where('name', 'A')->firstOrFail();
            $scores = $group->matches()->with('homeTeam', 'awayTeam')->get()->mapWithKeys(fn ($m) => [$m->id => [
                'home' => $m->homeTeam->name === 'Svizzera' ? 1 : 0,
                'away' => $m->awayTeam->name === 'Svizzera' ? 1 : 0,
            ]])->all();

            $response = $this->followingRedirects()->post(route('entries.groups.save', [$entry, $group]), ['predictions' => $scores])
                ->assertSee('data-stale-after-save', false);
            $warned ? $response->assertSee("Rischi l'esclusione dalla maglia nera.", false)
                : $response->assertDontSee("Rischi l'esclusione", false);
        }
    }

    public function test_my_entries_show_the_real_points(): void
    {
        $this->entry('win', ['A-1' => [2, 1]], 'Esatto');
        $this->entry('lose', ['A-1' => [3, 2]], 'Quasi');
        $this->euro->matches()->where('slot', 'A-1')->update(['home_goals' => 2, 'away_goals' => 1]);

        $text = preg_replace('/\s+/', ' ', strip_tags($this->get(route('entries.index'))->assertOk()->getContent()));
        $this->assertMatchesRegularExpression('/Esatto Per vincere .*?Punti 30 /', $text);
        $this->assertMatchesRegularExpression('/Quasi Per perdere .*?Punti 24 /', $text);
    }

    public function test_players_never_read_schedina(): void
    {
        $entry = $this->entry('lose');
        $this->flipWinner($entry, 'SF-1');
        $urls = ['/', '/landing-page', '/regole', '/torneo', '/classifica', '/pronostici', '/pronostici/nuovo', ...$this->entryPages($entry)];

        foreach ($urls as $url) {
            $this->assertStringNotContainsStringIgnoringCase('schedin', $this->get($url)->assertOk()->getContent(), $url);
        }

        auth()->logout();
        $this->assertStringNotContainsStringIgnoringCase('schedin', $this->get('/')->assertOk()->getContent());
    }
}
