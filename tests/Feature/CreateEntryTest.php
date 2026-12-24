<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateEntryTest extends TestCase
{
    use RefreshDatabase;

    private Tournament $euro;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        config(['football.ignore_deadline' => true]);
    }

    private function post_entry(User $user, array $data = [])
    {
        return $this->actingAs($user)->post('/pronostici', $data + [
            'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/pronostici/nuovo')->assertRedirect('/login');
    }

    public function test_user_sees_the_form(): void
    {
        $this->actingAs(User::factory()->create())->get('/pronostici/nuovo')
            ->assertOk()->assertSee('Crea pronostico')->assertSee('Europei');
    }

    public function test_user_creates_an_entry(): void
    {
        $user = User::factory()->create();
        $this->post_entry($user, ['name' => '  Il Mago  ', 'type' => 'lose'])->assertSessionHasNoErrors()->assertRedirect('/pronostici');

        $this->assertDatabaseHas('entries', ['user_id' => $user->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'lose']);
    }

    public function test_name_is_required_max_40_and_unique_in_tournament(): void
    {
        $user = User::factory()->create();
        $this->post_entry($user, ['name' => ''])->assertSessionHasErrors('name');
        $this->post_entry($user, ['name' => str_repeat('a', 41)])->assertSessionHasErrors('name');

        $this->post_entry(User::factory()->create(), ['name' => 'Preso']);
        $this->post_entry($user, ['name' => 'Preso'])->assertSessionHasErrors('name');
    }

    public function test_type_must_be_win_or_lose(): void
    {
        $this->post_entry(User::factory()->create(), ['type' => 'draw'])->assertSessionHasErrors('type');
    }

    public function test_at_most_two_entries_per_user_and_tournament(): void
    {
        $user = User::factory()->create();
        $this->post_entry($user, ['name' => 'Uno']);
        $this->post_entry($user, ['name' => 'Due']);
        $this->post_entry($user, ['name' => 'Tre'])->assertSessionHasErrors('tournament_id');

        $this->assertSame(2, Entry::where('user_id', $user->id)->count());
    }

    public function test_closed_tournament_is_rejected(): void
    {
        config(['football.ignore_deadline' => false]); // gli Europei 2024 sono chiusi dal 14/6/2024
        $this->post_entry(User::factory()->create())->assertSessionHasErrors('tournament_id');
    }

    public function test_tournament_not_yet_open_is_rejected(): void
    {
        $wwc = Tournament::where('slug', '!=', 'europei-2024')->firstOrFail();
        $this->post_entry(User::factory()->create(), ['tournament_id' => $wwc->id])->assertSessionHasErrors('tournament_id');
    }

    public function test_my_entries_lists_only_my_entries(): void
    {
        $me = User::factory()->create();
        $this->post_entry($me, ['name' => 'Il Mago', 'type' => 'win']);
        $this->post_entry($me, ['name' => 'Maglia Nera Pro', 'type' => 'lose']);
        $this->post_entry(User::factory()->create(), ['name' => 'Di Un Altro']);

        $this->actingAs($me)->get('/pronostici')->assertOk()
            ->assertSee('Il Mago')->assertSee('Maglia Nera Pro')
            ->assertSee('Per vincere')->assertSee('Per perdere')
            ->assertSee('2/2 pronostici')->assertSee('0/51')
            ->assertDontSee('Di Un Altro');
    }

    public function test_my_entries_empty_state(): void
    {
        $this->actingAs(User::factory()->create())->get('/pronostici')
            ->assertOk()->assertSee('Non hai ancora nessun pronostico.');
    }

    public function test_my_entries_requires_login(): void
    {
        $this->get('/pronostici')->assertRedirect('/login');
    }
}
