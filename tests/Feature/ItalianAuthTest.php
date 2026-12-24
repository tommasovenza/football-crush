<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Accesso, registrazione e reset password: testi in italiano e reset senza errori 500. */
class ItalianAuthTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create(['email' => 'anna@example.com']);
    }

    private function requestReset(): string
    {
        $this->post('/forget-password', ['email' => 'anna@example.com'])
            ->assertRedirect('/forget-password')
            ->assertSessionHas('message', "Ti abbiamo inviato un'email con il link per reimpostare la password.");

        return DB::table('password_reset_tokens')->where('email', 'anna@example.com')->sole()->token;
    }

    private function newPassword(string $token, string $email = 'anna@example.com')
    {
        return $this->from("/reset-password/$token")->post('/reset-password', [
            'token' => $token, 'email' => $email,
            'password' => 'nuova-password', 'password_confirmation' => 'nuova-password',
        ]);
    }

    public function test_pages_are_in_italian(): void
    {
        $pages = [
            '/login' => ['Accedi', 'Password dimenticata?', 'Non hai un account?'],
            '/register' => ['Registrati', 'Nome', 'Conferma password', 'Hai già un account?'],
            '/forget-password' => ['Password dimenticata', 'Invia il link'],
            '/reset-password/abc' => ['Nuova password', 'Salva la nuova password'],
        ];

        foreach ($pages as $url => $texts) {
            $response = $this->get($url)->assertOk();
            foreach ($texts as $text) {
                $response->assertSee($text);
            }
            foreach (['Log In', 'Login', 'Sign Up', 'Register', 'Reset Password', 'Insert', 'Back', 'gigs'] as $english) {
                $response->assertDontSeeText($english);
            }
        }
    }

    public function test_login_and_logout_messages(): void
    {
        $this->user();

        $this->post('/user/authenticate', ['email' => 'anna@example.com', 'password' => 'sbagliata'])
            ->assertSessionHasErrors(['email' => 'Email o password non corrette.']);
        $this->post('/user/authenticate', ['email' => 'anna@example.com', 'password' => 'password'])
            ->assertRedirect('/landing-page')->assertSessionHas('message', 'Accesso effettuato');
        $this->post('/logout')->assertRedirect('/login')->assertSessionHas('message', "Hai effettuato l'uscita");
    }

    public function test_registration_errors(): void
    {
        $this->user();

        $this->post('/store-user', ['name' => 'Al', 'email' => 'anna@example.com', 'password' => 'segreta1', 'password_confirmation' => 'altra'])
            ->assertSessionHasErrors([
                'name' => 'Il campo nome deve avere almeno 3 caratteri.',
                'email' => 'Questa email è già registrata.',
                'password' => 'Le due password non coincidono.',
            ]);
        $this->post('/store-user', [])->assertSessionHasErrors(['name' => 'Il campo nome è obbligatorio.']);
    }

    public function test_registration_needs_a_valid_email(): void
    {
        $data = ['name' => 'Anna', 'password' => 'segreta1', 'password_confirmation' => 'segreta1'];

        foreach (['anna', 'anna@', '@example.com', 'anna example.com', str_repeat('a', 250).'@example.com'] as $email) {
            $this->post('/store-user', [...$data, 'email' => $email])->assertSessionHasErrors('email');
        }
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);

        $this->post('/store-user', [...$data, 'email' => 'anna@example.com'])->assertRedirect('/landing-page');
        $this->assertDatabaseHas('users', ['email' => 'anna@example.com']);
    }

    public function test_reset_for_an_unknown_email(): void
    {
        $this->post('/forget-password', ['email' => 'nessuno@example.com'])
            ->assertSessionHasErrors(['email' => "Non c'è nessun account con questa email."]);
    }

    public function test_reset_email_is_in_italian_and_the_link_works_once(): void
    {
        $user = $this->user();
        $token = $this->requestReset();

        $mail = Mail::mailer()->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame('Reimposta la tua password di Football Crush', $mail->getSubject());
        $this->assertStringContainsString('Reimposta la password', $mail->getHtmlBody());
        $this->assertStringContainsString(route('reset-password', $token), $mail->getHtmlBody());

        $this->newPassword($token)->assertRedirect('/login')
            ->assertSessionHas('message', 'Password reimpostata: ora puoi accedere.');
        $this->assertTrue(Hash::check('nuova-password', $user->fresh()->password));

        $this->newPassword($token)->assertRedirect("/reset-password/$token")->assertSessionHasErrors('email');
    }

    public function test_invalid_link_shows_a_message_and_keeps_the_password(): void
    {
        $user = $this->user();
        $this->requestReset();

        $this->followingRedirects()->newPassword('inventato')->assertOk()->assertSee('Il link non è valido');
        $this->assertTrue(Hash::check('password', $user->fresh()->password));
    }

    public function test_a_second_request_replaces_the_first_link(): void
    {
        $this->user();
        $first = $this->requestReset();
        $second = $this->requestReset();

        $this->assertNotSame($first, $second);
        $this->newPassword($first)->assertSessionHasErrors('email');
        $this->newPassword($second)->assertRedirect('/login');
    }

    public function test_link_is_valid_for_60_minutes(): void
    {
        $user = $this->user();
        $token = $this->requestReset();
        $this->freezeTime();
        DB::table('password_reset_tokens')->update(['created_at' => now()]);

        $this->travel(59)->minutes();
        $this->get("/reset-password/$token")->assertOk();

        $this->travel(2)->minutes();
        $expired = 'Il link è scaduto: vale 60 minuti. Richiedine uno nuovo.';
        $this->get("/reset-password/$token")->assertRedirect('/forget-password')->assertSessionHasErrors(['email' => $expired]);
        $this->newPassword($token)->assertRedirect('/forget-password')->assertSessionHasErrors(['email' => $expired]);
        $this->get('/forget-password')->assertSee($expired);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        // un nuovo link torna a funzionare
        $this->newPassword($this->requestReset())->assertRedirect('/login');
    }

    public function test_error_pages_are_in_italian(): void
    {
        $this->get('/non-esiste')->assertNotFound()->assertSee('Pagina non trovata');
    }

    public function test_every_laravel_validation_message_is_translated(): void
    {
        $keys = fn (string $file) => array_keys(Arr::dot(Arr::except(require $file, ['custom', 'attributes'])));

        $this->assertSame([], array_values(array_diff(
            $keys(base_path('vendor/laravel/framework/src/Illuminate/Translation/lang/en/validation.php')),
            $keys(lang_path('it/validation.php')),
        )));
    }
}
