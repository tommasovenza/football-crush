<?php

namespace Tests\Feature;

use App\Models\Entry;
use App\Models\Tournament;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\Concerns\FillsEntries;
use Tests\TestCase;

/** Profilo e cancellazione dell'account. */
class DeleteAccountTest extends TestCase
{
    use FillsEntries, RefreshDatabase;

    private const VALID = ['password' => 'password', 'confirm' => '1'];

    private function user(string $email = 'anna@example.com', bool $admin = false): User
    {
        $user = User::factory()->create(['email' => $email]);
        $user->forceFill(['is_admin' => $admin])->save();

        return $user;
    }

    private function entryOf(User $user, string $name): Entry
    {
        $entry = $user->entries()->create([
            'tournament_id' => Tournament::where('slug', 'europei-2024')->sole()->id, 'name' => $name, 'type' => 'win',
        ]);
        $this->fillEntry($entry);

        return $entry;
    }

    private function deleteAccount(User $user, array $data = self::VALID)
    {
        return $this->actingAs($user)->from('/profilo')->delete('/profilo', $data);
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/profilo')->assertRedirect('/login');
        $this->delete('/profilo', self::VALID)->assertRedirect('/login');
    }

    public function test_profile_shows_the_user_and_is_in_the_menu(): void
    {
        $user = $this->user();

        $this->actingAs($user)->get('/profilo')->assertOk()
            ->assertSee($user->name)->assertSee('anna@example.com')->assertSee('Elimina account')
            ->assertSee('href="'.route('profile.show').'"', false)
            ->assertDontSee('schedin');
    }

    public function test_deletes_account_entries_sessions_and_reset_link_but_nothing_of_others(): void
    {
        $this->seed(DatabaseSeeder::class);
        [$anna, $bruno] = [$this->user(), $this->user('bruno@example.com')];
        $mine = $this->entryOf($anna, 'Pronostico di Anna');
        $other = $this->entryOf($bruno, 'Pronostico di Bruno');
        foreach ([$anna, $bruno] as $u) {
            DB::table('sessions')->insert(['id' => "s$u->id", 'user_id' => $u->id, 'payload' => '', 'last_activity' => 0]);
            DB::table('password_reset_tokens')->insert(['email' => $u->email, 'token' => 'x']);
        }
        // Il torneo è già iniziato: la classifica è pubblica e l'account si cancella lo stesso.
        $this->get('/classifica')->assertSee('Pronostico di Anna');

        $this->deleteAccount($anna)->assertRedirect('/')
            ->assertSessionHas('message', 'Il tuo account e i tuoi pronostici sono stati eliminati.');

        $this->assertGuest();
        $this->assertSame(['bruno@example.com'], User::pluck('email')->all());
        $this->assertSame([$other->id], Entry::pluck('id')->all());
        $this->assertDatabaseMissing('predictions', ['entry_id' => $mine->id]);
        $this->assertDatabaseHas('predictions', ['entry_id' => $other->id]);
        $this->assertSame([$bruno->id], DB::table('sessions')->pluck('user_id')->all());
        $this->assertSame(['bruno@example.com'], DB::table('password_reset_tokens')->pluck('email')->all());
        $this->get('/classifica')->assertDontSee('Pronostico di Anna')->assertSee('Pronostico di Bruno');
    }

    public function test_logout_does_not_save_the_deleted_user_again(): void
    {
        $user = $this->user();
        $this->assertNotEmpty($user->remember_token);

        $this->deleteAccount($user)->assertRedirect('/');

        $this->assertDatabaseCount('users', 0);
    }

    public function test_wrong_or_missing_password_deletes_nothing(): void
    {
        $user = $this->user();

        $this->deleteAccount($user, ['password' => 'sbagliata', 'confirm' => '1'])
            ->assertRedirect('/profilo')->assertSessionHasErrors(['password' => 'La password non è corretta.']);
        $this->deleteAccount($user, ['confirm' => '1'])->assertSessionHasErrors('password');

        $this->assertModelExists($user);
        $this->assertAuthenticatedAs($user);
    }

    public function test_confirmation_is_required(): void
    {
        $user = $this->user();

        $this->deleteAccount($user, ['password' => 'password'])
            ->assertSessionHasErrors(['confirm' => 'Spunta la casella per confermare.']);

        $this->assertModelExists($user);
    }

    public function test_the_only_admin_cannot_delete_the_account(): void
    {
        $admin = $this->user(admin: true);
        $this->user('bruno@example.com');

        $this->actingAs($admin)->get('/profilo')
            ->assertSee('data-only-admin', false)->assertDontSee('name="confirm"', false);
        $this->deleteAccount($admin)->assertRedirect('/profilo')->assertSessionHasErrors('account');

        $this->assertModelExists($admin);
        $this->assertAuthenticatedAs($admin);
    }

    public function test_one_of_two_admins_can_delete_the_account_and_the_last_cannot(): void
    {
        [$first, $last] = [$this->user(admin: true), $this->user('bruno@example.com', admin: true)];

        $this->deleteAccount($first)->assertRedirect('/');
        $this->deleteAccount($last)->assertSessionHasErrors('account');

        $this->assertModelMissing($first);
        $this->assertModelExists($last);
    }
}
