<?php

namespace Tests\Feature;

use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\Entry;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Support\RealQualifiers;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\FillsEntries;
use Tests\Concerns\PlaysEuro2024;
use Tests\TestCase;

/** Tutto il torneo inserito dalle pagine admin, fino alla pagina /classifica. */
class AdminTournamentFlowTest extends TestCase
{
    use FillsEntries, PlaysEuro2024, RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
    }

    private function entry(string $name, string $type): Entry
    {
        return Entry::create(['user_id' => User::factory()->create()->id, 'tournament_id' => $this->euro->id, 'name' => $name, 'type' => $type]);
    }

    /** Un pronostico con tutti i risultati veri, compilato prima che si giochi. */
    private function perfectEntry(): void
    {
        $entry = $this->entry('Indovino', 'win');

        foreach ($this->euro->matches()->where('stage', Stage::Group)->get() as $m) {
            [$home, $away] = self::GROUP_RESULTS[$m->slot];
            $entry->predictions()->create(['match_id' => $m->id, 'home_goals' => $home, 'away_goals' => $away]);
        }
        foreach (self::KNOCKOUT_RESULTS as $slot => [$home, $away, $decidedIn, $winner]) {
            $m = $this->bracketOf($entry)->match($slot);
            $entry->predictions()->create([
                'match_id' => $m->match->id, 'home_goals' => $home, 'away_goals' => $away,
                'home_team_id' => $m->home->id, 'away_team_id' => $m->away->id,
                'winner_team_id' => $this->team($winner), 'decided_in' => DecidedIn::from($decidedIn),
            ]);
        }
    }

    private function team(string $flag): int
    {
        return Team::where('flag_code', $flag)->value('id');
    }

    private function save(string $slot, array $result): void
    {
        $match = $this->euro->matches()->where('slot', $slot)->firstOrFail();
        [$home, $away, $decidedIn, $winner] = $result + [2 => null, 3 => null];

        $this->put(route('admin.matches.update', $match), [
            'home' => $home, 'away' => $away,
            'home_team' => $match->home_team_id, 'away_team' => $match->away_team_id,
            'decided_in' => $decidedIn, 'winner' => $winner ? $this->team($winner) : null,
        ])->assertSessionHasNoErrors();
    }

    public function test_from_the_first_result_to_the_final_ranking(): void
    {
        $this->perfectEntry();
        $this->fillEntry($this->entry('Pareggione', 'lose')); // gironi tutti 0-0

        $admin = User::factory()->create(['email' => 'admin@example.com']);
        $this->artisan('user:admin', ['email' => 'admin@example.com']);
        $this->actingAs($admin->fresh());

        foreach (self::GROUP_RESULTS as $slot => $result) {
            $this->save($slot, $result);
        }
        // Gironi: 36 risultati esatti da 30 punti.
        $this->get('/classifica')->assertSeeTextInOrder(['Classifica principale', 'Indovino', '36', '1080', 'Maglia nera', 'Pareggione']);

        $qualifiers = new RealQualifiers($this->euro->fresh());
        $this->put('/admin/ottavi', [
            'fingerprint' => $qualifiers->fingerprint(),
            'teams' => array_map(fn (Team $team) => $team->id, $qualifiers->computed),
        ])->assertSessionHasNoErrors();
        // 16 squadre agli ottavi da 9 punti.
        $this->get('/classifica')->assertSeeTextInOrder(['Indovino', '36', (string) (1080 + 144)]);

        foreach (self::KNOCKOUT_RESULTS as $slot => $result) {
            $this->save($slot, $result);
        }
        // Arrivi 144+144+108+72, partite 8×36+4×72+2×108+144, prima e seconda 150.
        $this->get('/classifica')->assertSeeTextInOrder(['Indovino', '51', (string) (1080 + 468 + 936 + 150), 'Maglia nera', 'Pareggione']);
        $this->get('/admin/partite')->assertDontSee('data-needs-result', false);

        // La finale era 1-2: restano solo i 6 punti dei 90', per 4. Via anche il podio.
        $this->save('F', [1, 2, 'regular', 'gb-eng']);
        $this->get('/classifica')->assertSeeTextInOrder(['Indovino', '50', (string) (2634 - 144 + 24 - 150)]);
    }

    public function test_admin_pages_never_say_schedina(): void
    {
        $this->playGroups($this->euro);
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $this->actingAs($admin);
        $match = $this->euro->matches()->where('slot', 'A-1')->firstOrFail();

        foreach (['/admin', '/admin/partite', '/admin/ottavi', route('admin.matches.show', $match)] as $url) {
            $this->assertStringNotContainsStringIgnoringCase('schedin', $this->get($url)->assertOk()->getContent(), $url);
        }
    }
}
