<?php

namespace Tests\Feature;

use App\Models\Tournament;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    // --- Regole ---

    public function test_rules_page_is_public(): void
    {
        $this->get('/regole')
            ->assertOk()
            ->assertSee('Come si gioca')
            ->assertSee('Risultato esatto')
            ->assertSee('maglia nera')
            ->assertSee('54 punti', false);
    }

    public function test_old_rules_url_redirects(): void
    {
        $this->get('/rules')->assertRedirect('/regole');
    }

    public function test_rules_page_shows_the_active_tournament_format(): void
    {
        $euro = Tournament::where('slug', 'europei-2024')->firstOrFail();

        $this->get('/regole')
            ->assertSee($euro->name)
            ->assertSeeInOrder(['Gironi', '6', 'Passano per girone', '2', 'Migliori terze', '4']);
    }

    public function test_rules_page_works_without_tournaments(): void
    {
        Tournament::query()->delete();

        $this->get('/regole')->assertOk()->assertDontSee('il formato');
    }
}
