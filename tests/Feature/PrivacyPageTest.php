<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PrivacyPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_page_is_public_and_says_what_is_collected_and_why(): void
    {
        config(['football.privacy_email' => 'contatto@example.com']);

        $this->get('/privacy')->assertOk()
            ->assertSeeInOrder(['Nome', 'Email', 'Password', 'Pronostici', 'Indirizzo IP', 'Cookie', 'Elimina account'])
            ->assertSee('href="mailto:contatto@example.com"', false)
            ->assertSee('href="'.route('login').'"', false)
            ->assertDontSee('schedin');
    }

    public function test_page_works_without_a_contact_email(): void
    {
        config(['football.privacy_email' => null]);

        $this->get('/privacy')->assertOk()->assertDontSee('mailto:');
    }

    public function test_logged_in_users_get_the_link_to_delete_the_account(): void
    {
        $this->actingAs(User::factory()->create())->get('/privacy')
            ->assertSee('apri il <a href="'.route('profile.show').'"', false);
    }

    public function test_footer_and_registration_link_to_the_page(): void
    {
        $link = 'href="'.route('privacy').'"';

        $this->get('/')->assertSee($link, false);
        $this->get('/register')->assertSee('come usiamo i tuoi dati');
        $this->assertSame(2, substr_count($this->get('/register')->getContent(), $link));
    }
}
