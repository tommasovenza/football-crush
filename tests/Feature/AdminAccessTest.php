<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/** Chi entra nell'area admin e come si diventa admin. */
class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true])->save();

        return $user;
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
    }

    public function test_players_get_an_error(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')
            ->assertForbidden()
            ->assertSee('Pagina riservata agli admin.');
    }

    public function test_admin_sees_the_area(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Germania 2024');
    }

    public function test_area_works_without_tournaments(): void
    {
        $this->actingAs($this->admin())->get('/admin')->assertOk()->assertSee('Nessun torneo');
    }

    /** Vale anche per le rotte aggiunte in seguito. */
    public function test_every_admin_route_is_protected(): void
    {
        $routes = collect(Route::getRoutes()->getRoutes())
            ->filter(fn ($r) => $r->uri() === 'admin' || str_starts_with($r->uri(), 'admin/'));

        $this->assertNotEmpty($routes);
        foreach ($routes as $route) {
            $this->assertContains('auth', $route->gatherMiddleware(), $route->uri());
            $this->assertContains('can:admin', $route->gatherMiddleware(), $route->uri());
        }
    }

    public function test_only_admins_see_the_menu_link(): void
    {
        $link = 'href="'.route('admin.index').'"';

        $this->get('/regole')->assertOk()->assertDontSee($link, false);
        $this->actingAs(User::factory()->create())->get('/regole')->assertOk()->assertDontSee($link, false);
        $this->actingAs($this->admin())->get('/regole')->assertOk()->assertSee($link, false);
    }

    public function test_command_grants_and_revokes(): void
    {
        $user = User::factory()->create(['email' => 'anna@example.com']);
        $other = User::factory()->create();

        $this->artisan('user:admin', ['email' => 'anna@example.com'])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->assertFalse($other->fresh()->is_admin);

        $this->artisan('user:admin', ['email' => 'anna@example.com', '--revoke' => true])->assertSuccessful();
        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_command_fails_for_unknown_email(): void
    {
        $this->artisan('user:admin', ['email' => 'nessuno@example.com'])
            ->expectsOutputToContain('Nessun utente registrato')
            ->assertFailed();
    }

    public function test_registration_cannot_create_an_admin(): void
    {
        $this->post('/store-user', [
            'name' => 'Furbo', 'email' => 'furbo@example.com',
            'password' => 'segreta1', 'password_confirmation' => 'segreta1',
            'is_admin' => 1,
        ])->assertRedirect('/landing-page');

        $this->assertFalse(User::where('email', 'furbo@example.com')->firstOrFail()->is_admin);
    }
}
