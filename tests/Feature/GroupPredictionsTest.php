<?php

namespace Tests\Feature;

use App\Enums\Stage;
use App\Models\Entry;
use App\Models\Group;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GroupPredictionsTest extends TestCase
{
    use RefreshDatabase;

    private Tournament $euro;
    private User $user;
    private Entry $entry;
    private Group $groupA;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        config(['football.ignore_deadline' => false]);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        // Di base il torneo è aperto: la scadenza si sposta nel futuro.
        $this->euro->update(['predictions_close_at' => now()->addMonth()]);

        $this->user = User::factory()->create();
        $this->entry = Entry::create([
            'user_id' => $this->user->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);
        $this->groupA = $this->euro->groups()->where('name', 'A')->firstOrFail();
    }

    /** Partite del girone A in ordine di calcio d'inizio. */
    private function matchesA()
    {
        return $this->groupA->matches()->where('stage', Stage::Group)
            ->with(['homeTeam', 'awayTeam'])->orderBy('kickoff_at')->get();
    }

    private function saveA(array $predictions, ?User $as = null)
    {
        return $this->actingAs($as ?? $this->user)
            ->post(route('entries.groups.save', [$this->entry, $this->groupA]), ['predictions' => $predictions]);
    }

    /** Pronostici del girone A: stesso risultato per tutte le partite. */
    private function allA(int $home, int $away): array
    {
        return $this->matchesA()->mapWithKeys(fn ($m) => [$m->id => ['home' => $home, 'away' => $away]])->all();
    }

    private function close(): void
    {
        $this->euro->update(['predictions_close_at' => now()->subMinute()]);
    }

    // --- Pagina e permessi ---

    public function test_the_entry_card_links_to_the_groups_page(): void
    {
        $this->actingAs($this->user)->get('/pronostici')
            ->assertOk()
            ->assertSee(route('entries.groups', $this->entry), false);
    }

    public function test_page_shows_groups_and_matches_with_italian_time(): void
    {
        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertOk()
            ->assertSeeInOrder(['Girone', 'A', 'Girone', 'B', 'Girone', 'F'], false)
            ->assertSee('Germania')
            ->assertSee('Scozia')
            ->assertSee('fi fi-de', false)
            ->assertSee('ven 14 giu · 21:00'); // 19:00 UTC = 21:00 a Roma
    }

    public function test_groups_are_in_a_slider_with_letter_buttons_and_arrows(): void
    {
        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertSee('data-group-slider', false)
            ->assertSee('data-slide-to="5"', false)
            ->assertSeeInOrder(['Girone <span class="text-gold">B', '&lsaquo; Girone A', 'Girone C &rsaquo;'], false);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('entries.groups', $this->entry))->assertRedirect('/login');
    }

    public function test_other_users_entry_is_forbidden(): void
    {
        $other = User::factory()->create();

        $this->actingAs($other)->get(route('entries.groups', $this->entry))->assertForbidden();
        $this->saveA($this->allA(1, 0), $other)->assertForbidden();

        $this->assertSame(0, $this->entry->predictions()->count());
    }

    public function test_group_of_another_tournament_is_not_found(): void
    {
        $otherGroup = Group::where('tournament_id', '!=', $this->euro->id)->firstOrFail();

        $this->actingAs($this->user)
            ->post(route('entries.groups.save', [$this->entry, $otherGroup]), ['predictions' => [1 => ['home' => 1, 'away' => 0]]])
            ->assertNotFound();
    }

    // --- Salvataggio ---

    public function test_saves_the_group_and_redirects_to_it(): void
    {
        $this->saveA($this->allA(2, 1))
            ->assertRedirect(route('entries.groups', $this->entry).'#girone-A')
            ->assertSessionHasNoErrors()
            ->assertSessionHas('saved_group', $this->groupA->id);

        $this->assertSame(6, $this->entry->predictions()->count());
        $this->assertSame(6, $this->entry->predictions()->where('home_goals', 2)->where('away_goals', 1)->count());
    }

    public function test_saved_values_are_shown_in_the_fields(): void
    {
        $match = $this->matchesA()->first();
        $this->saveA([$match->id => ['home' => 3, 'away' => 7]]);

        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertSee('name="predictions['.$match->id.'][home]"', false)
            ->assertSee('value="3"', false)
            ->assertSee('value="7"', false);
    }

    public function test_saving_again_updates_without_duplicates(): void
    {
        $this->saveA($this->allA(2, 1));
        $this->saveA($this->allA(0, 0));

        $this->assertSame(6, $this->entry->predictions()->count());
        $this->assertSame(6, $this->entry->predictions()->where('home_goals', 0)->where('away_goals', 0)->count());
    }

    public function test_empty_fields_remove_the_prediction(): void
    {
        $this->saveA($this->allA(2, 1));

        $predictions = $this->allA(2, 1);
        $first = array_key_first($predictions);
        $predictions[$first] = ['home' => null, 'away' => null];
        $this->saveA($predictions)->assertSessionHasNoErrors();

        $this->assertSame(5, $this->entry->predictions()->count());
        $this->assertFalse($this->entry->predictions()->where('match_id', $first)->exists());
    }

    public function test_goals_must_be_between_0_and_20(): void
    {
        $id = $this->matchesA()->first()->id;

        foreach ([[21, 0], [-1, 0], ['due', 0], [1.5, 0]] as [$home, $away]) {
            $this->saveA([$id => ['home' => $home, 'away' => $away]])
                ->assertSessionHasErrorsIn('group'.$this->groupA->id, "predictions.$id.home");
        }

        $this->saveA([$id => ['home' => 20, 'away' => 0]])->assertSessionHasNoErrors();
        $this->assertSame(20, $this->entry->predictions()->first()->home_goals);
    }

    public function test_one_field_alone_is_an_error_and_nothing_is_saved(): void
    {
        $predictions = $this->allA(1, 1);
        $last = array_key_last($predictions);
        $predictions[$last] = ['home' => 2, 'away' => null];

        $this->saveA($predictions)
            ->assertSessionHasErrorsIn('group'.$this->groupA->id, "predictions.$last.away");

        $this->assertSame(0, $this->entry->predictions()->count());
    }

    public function test_matches_of_other_groups_are_ignored(): void
    {
        $matchB = $this->euro->groups()->where('name', 'B')->first()->matches()->first();

        $this->saveA($this->allA(1, 0) + [$matchB->id => ['home' => 4, 'away' => 4]]);

        $this->assertSame(6, $this->entry->predictions()->count());
        $this->assertFalse($this->entry->predictions()->where('match_id', $matchB->id)->exists());
    }

    // --- Classifica ---

    public function test_standings_are_computed_from_the_predictions(): void
    {
        // Girone A: Germania, Scozia, Ungheria, Svizzera. La Germania vince tutto 3-0,
        // le altre pareggiano 1-1 tra loro.
        $predictions = $this->matchesA()->mapWithKeys(function ($m) {
            $home = $m->homeTeam->name === 'Germania' ? 3 : ($m->awayTeam->name === 'Germania' ? 0 : 1);
            $away = $m->awayTeam->name === 'Germania' ? 3 : ($m->homeTeam->name === 'Germania' ? 0 : 1);

            return [$m->id => ['home' => $home, 'away' => $away]];
        })->all();
        $this->saveA($predictions);

        $response = $this->actingAs($this->user)->get(route('entries.groups', $this->entry));
        $standings = $response->viewData('standings')[$this->groupA->id];

        $this->assertSame('Germania', $standings[0]['team']->name);
        $this->assertSame(9, $standings[0]['points']);
        $this->assertSame(9, $standings[0]['goal_difference']);
        $this->assertSame(9, $standings[0]['goals_for']);

        // Le altre tre a pari merito (2 punti, -3, 2 gol fatti): ranking FIFA
        // vuoto, quindi ordine alfabetico.
        $this->assertSame(['Scozia', 'Svizzera', 'Ungheria'], array_map(fn ($r) => $r['team']->name, array_slice($standings, 1)));
        $this->assertSame([2, 2, 2], array_column(array_slice($standings, 1), 'points'));

        $response->assertSee('La tua classifica')->assertSeeInOrder(['Germania', 'Scozia', 'Svizzera', 'Ungheria']);
    }

    public function test_standings_count_only_predicted_matches(): void
    {
        $this->saveA([$this->matchesA()->first()->id => ['home' => 1, 'away' => 0]]);

        $standings = $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->viewData('standings')[$this->groupA->id];

        // Chi vince è primo, chi perde (-1) scende sotto le squadre senza partite.
        $this->assertSame([1, 0, 0, 1], array_column($standings, 'played'));
        $this->assertSame([3, 0, 0, 0], array_column($standings, 'points'));
    }

    // --- Blocco dopo la scadenza ---

    public function test_after_the_deadline_fields_are_locked(): void
    {
        $this->saveA($this->allA(2, 1));
        $this->close();

        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertOk()
            ->assertSee('Pronostici chiusi')
            ->assertSee('disabled', false)
            ->assertSee('value="2"', false)
            ->assertDontSee('Salva girone');
    }

    public function test_after_the_deadline_saving_is_refused(): void
    {
        $this->saveA($this->allA(2, 1));
        $this->close();

        $this->saveA($this->allA(0, 0))
            ->assertRedirect(route('entries.groups', $this->entry).'#girone-A')
            ->assertSessionHasErrorsIn('group'.$this->groupA->id, 'locked');

        $this->assertSame(6, $this->entry->predictions()->where('home_goals', 2)->count());
    }

    public function test_ignore_deadline_lets_you_save_after_the_deadline(): void
    {
        $this->close();
        config(['football.ignore_deadline' => true]);

        $this->actingAs($this->user)->get(route('entries.groups', $this->entry))
            ->assertDontSee('Pronostici chiusi')
            ->assertSee('Salva girone A');

        $this->saveA($this->allA(1, 0))->assertSessionHasNoErrors();
        $this->assertSame(6, $this->entry->predictions()->count());
    }

    public function test_ignore_deadline_works_only_in_local(): void
    {
        $config = fn () => require config_path('football.php');
        $setEnv = function (string $key, ?string $value) {
            foreach ([&$_SERVER, &$_ENV] as &$vars) {
                if ($value === null) {
                    unset($vars[$key]);
                } else {
                    $vars[$key] = $value;
                }
            }
            putenv($value === null ? $key : "$key=$value");
        };
        // PHPUnit imposta APP_ENV in $_ENV e putenv, non in $_SERVER: ogni fonte va rimessa com'era,
        // altrimenti i test dopo leggono APP_ENV dal .env di sviluppo.
        $keys = ['APP_ENV', 'FOOTBALL_IGNORE_DEADLINE'];
        $original = [$_SERVER, $_ENV, array_map(getenv(...), array_combine($keys, $keys))];

        $setEnv('FOOTBALL_IGNORE_DEADLINE', 'true');
        try {
            $setEnv('APP_ENV', 'production');
            $this->assertFalse($config()['ignore_deadline']);

            $setEnv('APP_ENV', 'local');
            $this->assertTrue($config()['ignore_deadline']);
        } finally {
            [$_SERVER, $_ENV, $processEnv] = $original;
            foreach ($processEnv as $key => $value) {
                putenv($value === false ? $key : "$key=$value");
            }
        }
    }
}
