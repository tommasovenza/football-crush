<?php

namespace Tests\Feature;

use App\Enums\BracketStatus;
use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Bracket;
use App\Support\EntryStandings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Logica del tabellone: avanzamento dei turni e partite da ricontrollare. */
class BracketTest extends TestCase
{
    use RefreshDatabase;

    private const R16 = ['R16-1', 'R16-2', 'R16-3', 'R16-4', 'R16-5', 'R16-6', 'R16-7', 'R16-8'];
    private const QF = ['QF-1', 'QF-2', 'QF-3', 'QF-4'];

    private Tournament $euro;
    private Entry $entry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);

        $this->euro = Tournament::where('slug', 'europei-2024')->firstOrFail();
        // Gli Europei non hanno la finale 3° posto: si aggiunge con i source dei Mondiali.
        FootballMatch::create([
            'tournament_id' => $this->euro->id, 'stage' => Stage::ThirdPlace, 'slot' => 'TP',
            'home_source' => 'L:SF-1', 'away_source' => 'L:SF-2',
        ]);
        $this->entry = Entry::create([
            'user_id' => User::factory()->create()->id, 'tournament_id' => $this->euro->id, 'name' => 'Il Mago', 'type' => 'win',
        ]);

        // Tutte 0-0: classifiche in ordine alfabetico (vedi EntryBracketTest).
        $this->euro->matches()->where('stage', Stage::Group)->get()
            ->each(fn ($m) => $this->entry->predictions()->create(['match_id' => $m->id, 'home_goals' => 0, 'away_goals' => 0]));
    }

    /** Il tabellone riletto da zero dal database. */
    private function bracket(): Bracket
    {
        return new Bracket(new EntryStandings($this->entry->fresh('tournament')));
    }

    /** Salva un pronostico con le squadre che risultano ora: passa quella di casa o l'altra. */
    private function predict(string|array $slots, bool $homeWins = true): void
    {
        foreach ((array) $slots as $slot) {
            $m = $this->bracket()->match($slot);
            $this->entry->predictions()->updateOrCreate(['match_id' => $m->match->id], [
                'home_goals' => $homeWins ? 1 : 0, 'away_goals' => $homeWins ? 0 : 1,
                'home_team_id' => $m->home->id, 'away_team_id' => $m->away->id,
                'winner_team_id' => $homeWins ? $m->home->id : $m->away->id,
                'decided_in' => DecidedIn::Regular,
            ]);
        }
    }

    /** La Svizzera vince le sue partite del girone A e lo chiude prima. */
    private function setSwissGoals(int $goals): void
    {
        $this->euro->groups()->where('name', 'A')->first()->matches()->with(['homeTeam', 'awayTeam'])->get()
            ->each(function ($m) use ($goals) {
                $this->entry->predictions()->where('match_id', $m->id)->update([
                    'home_goals' => $m->homeTeam->name === 'Svizzera' ? $goals : 0,
                    'away_goals' => $m->awayTeam->name === 'Svizzera' ? $goals : 0,
                ]);
            });
    }

    private function assertTeams(?string $home, ?string $away, string $slot): void
    {
        $m = $this->bracket()->match($slot);
        $this->assertSame([$home, $away], [$m->home?->name, $m->away?->name], $slot);
    }

    private function assertStatus(BracketStatus $status, string $slot): void
    {
        $this->assertSame($status, $this->bracket()->match($slot)->status, $slot);
    }

    public function test_only_the_round_of_16_is_ready_at_the_start(): void
    {
        $this->assertSame(16, $this->bracket()->matches()->count());
        foreach (self::R16 as $slot) {
            $this->assertStatus(BracketStatus::Empty, $slot);
        }
        foreach ([...self::QF, 'SF-1', 'SF-2', 'TP', 'F'] as $slot) {
            $this->assertStatus(BracketStatus::Waiting, $slot);
        }
    }

    public function test_winner_advances_alone_while_the_other_team_is_unknown(): void
    {
        $this->predict('R16-1', homeWins: false); // Germania - Inghilterra

        $this->assertTeams(null, 'Inghilterra', 'QF-1'); // W:R16-3 - W:R16-1
        $this->assertStatus(BracketStatus::Waiting, 'QF-1');
    }

    public function test_draw_sends_through_the_team_chosen_on_penalties(): void
    {
        $m = $this->bracket()->match('R16-1');
        $this->entry->predictions()->create([
            'match_id' => $m->match->id, 'home_goals' => 1, 'away_goals' => 1,
            'home_team_id' => $m->home->id, 'away_team_id' => $m->away->id,
            'winner_team_id' => $m->away->id, 'decided_in' => DecidedIn::Penalties,
        ]);

        $this->assertSame('Inghilterra', $this->bracket()->match('R16-1')->winner()->name);
        $this->assertSame('Germania', $this->bracket()->match('R16-1')->loser()->name);
    }

    public function test_bracket_goes_from_round_of_16_to_final_and_third_place(): void
    {
        $this->predict([...self::R16, ...self::QF]);

        $this->assertTeams('Albania', 'Georgia', 'SF-1');
        $this->assertTeams('Danimarca', 'Belgio', 'SF-2');

        $this->predict('SF-1');
        $this->predict('SF-2', homeWins: false);

        $this->assertTeams('Albania', 'Belgio', 'F');
        $this->assertTeams('Georgia', 'Danimarca', 'TP');

        $this->predict(['TP', 'F']);
        $this->assertSame('Albania', $this->bracket()->match('F')->winner()->name);
        $this->assertTrue($this->bracket()->matches()->every(fn ($m) => $m->status === BracketStatus::Done));
    }

    public function test_changing_a_group_marks_only_the_matches_with_different_teams(): void
    {
        $this->predict(self::R16);
        $this->assertSame(0, $this->bracket()->staleCount());

        $this->setSwissGoals(1); // 1A: da Germania a Svizzera; 2A: da Scozia a Germania

        $this->assertTeams('Svizzera', 'Inghilterra', 'R16-1');
        $this->assertStatus(BracketStatus::Stale, 'R16-1');
        $this->assertStatus(BracketStatus::Stale, 'R16-2');
        $this->assertStatus(BracketStatus::Done, 'R16-3');
        $this->assertSame(2, $this->bracket()->staleCount());
        // Il pronostico resta salvato, ma non manda avanti nessuno.
        $this->assertSame(8, $this->bracket()->matches()->whereNotNull('prediction')->count());
        $this->assertTeams('Albania', null, 'QF-1');
    }

    public function test_putting_the_group_back_makes_the_bracket_valid_again(): void
    {
        $this->predict([...self::R16, ...self::QF]);
        $this->setSwissGoals(1);
        $this->assertStatus(BracketStatus::Waiting, 'QF-1');

        $this->setSwissGoals(0);

        $this->assertSame(0, $this->bracket()->staleCount());
        $this->assertStatus(BracketStatus::Done, 'QF-1');
    }

    public function test_confirming_with_the_same_winner_restores_the_next_rounds(): void
    {
        $this->predict('R16-1', homeWins: false);
        $this->predict(array_slice(self::R16, 1));
        $this->predict(self::QF);
        $this->setSwissGoals(1);

        // Passa di nuovo l'Inghilterra, contro la Svizzera invece della Germania.
        $this->predict('R16-1', homeWins: false);

        $this->assertStatus(BracketStatus::Done, 'QF-1');
    }

    public function test_changing_a_winner_marks_the_next_match(): void
    {
        $this->predict([...self::R16, ...self::QF]);

        $this->predict('R16-1', homeWins: false);

        $this->assertTeams('Albania', 'Inghilterra', 'QF-1');
        $this->assertStatus(BracketStatus::Stale, 'QF-1');
        $this->assertTeams(null, 'Georgia', 'SF-1');
    }

    public function test_no_team_enters_the_bracket_with_incomplete_groups(): void
    {
        $this->predict(self::R16);
        $this->entry->predictions()->oldest('id')->first()->delete();

        $this->assertTrue($this->bracket()->matches()->every(fn ($m) => $m->status === BracketStatus::Waiting));
        $this->assertSame(0, $this->bracket()->staleCount());
    }
}
