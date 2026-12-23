<?php

namespace Tests\Feature;

use App\Enums\BracketStatus;
use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\Entry;
use App\Models\FootballMatch;
use App\Models\Team;
use App\Models\Tournament;
use App\Models\User;
use App\Support\Bracket;
use App\Support\BracketMatch;
use App\Support\EntryScore;
use App\Support\EntryStandings;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Punti di una schedina: regole ed esempi di docs/regolamento.md. */
class EntryScoreTest extends TestCase
{
    use RefreshDatabase;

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
    }

    private function data(): EntryStandings
    {
        return new EntryStandings($this->entry->fresh('tournament'));
    }

    private function score(): EntryScore
    {
        return new EntryScore($this->data());
    }

    private function realMatch(string $slot): FootballMatch
    {
        return $this->euro->matches()->where('slot', $slot)->firstOrFail();
    }

    private function team(string $name): Team
    {
        return Team::where('name', $name)->firstOrFail();
    }

    /** Pronostico e risultato vero di una partita dei gironi. */
    private function groupMatch(string $slot, ?array $predicted, ?array $actual): void
    {
        $match = $this->realMatch($slot);
        if ($predicted) {
            $this->entry->predictions()->create(['match_id' => $match->id, 'home_goals' => $predicted[0], 'away_goals' => $predicted[1]]);
        }
        if ($actual) {
            $match->update(['home_goals' => $actual[0], 'away_goals' => $actual[1]]);
        }
    }

    /** Pronostici dei gironi: l'Italia vince tutte le sue partite, le altre finiscono 0-0. */
    private function predictGroupsWithItalyFirst(): void
    {
        $this->euro->matches()->where('stage', Stage::Group)->with(['homeTeam', 'awayTeam'])->get()
            ->each(fn ($m) => $this->entry->predictions()->create([
                'match_id' => $m->id,
                'home_goals' => $m->homeTeam->name === 'Italia' ? 1 : 0,
                'away_goals' => $m->awayTeam->name === 'Italia' ? 1 : 0,
            ]));
    }

    /** Compila i turni indicati: l'Italia vince (o perde in $lostIn), altrimenti passa la squadra di casa. */
    private function predictRounds(array $stages, ?Stage $lostIn = null): void
    {
        foreach ($stages as $stage) {
            foreach ((new Bracket($this->data()))->matches()->filter(fn ($m) => $m->match->stage === $stage) as $m) {
                $homeWins = $m->away->name === 'Italia' ? $stage === $lostIn
                    : ! ($m->home->name === 'Italia' && $stage === $lostIn);
                $this->entry->predictions()->create([
                    'match_id' => $m->match->id,
                    'home_goals' => $homeWins ? 1 : 0, 'away_goals' => $homeWins ? 0 : 1,
                    'home_team_id' => $m->home->id, 'away_team_id' => $m->away->id,
                    'winner_team_id' => $homeWins ? $m->home->id : $m->away->id,
                    'decided_in' => DecidedIn::Regular,
                ]);
            }
        }
    }

    /** Nella realtà la squadra gioca questa partita, contro un'avversaria che il giocatore non ha nel tabellone. */
    private function reallyPlays(string $team, string $slot): void
    {
        $inBracket = (new Bracket($this->data()))->matches()->flatMap(fn ($m) => [$m->home?->id, $m->away?->id])->filter();
        $used = $this->euro->matches()->where('stage', '!=', Stage::Group)->pluck('away_team_id')->filter();
        $opponent = $this->euro->groups()->with('teams')->get()->flatMap->teams
            ->pluck('id')->diff($inBracket)->diff($used)->first();
        $this->assertNotNull($opponent);

        $this->realMatch($slot)->update(['home_team_id' => $this->team($team)->id, 'away_team_id' => $opponent]);
    }

    /** Lo slot degli ottavi con questo source, per esempio 1B. */
    private function slotOf(string $source): string
    {
        return $this->euro->matches()->where('stage', Stage::RoundOf16)
            ->where(fn ($q) => $q->where('home_source', $source)->orWhere('away_source', $source))
            ->firstOrFail()->slot;
    }

    private const UP_TO_SEMIFINALS = [Stage::RoundOf16, Stage::QuarterFinal, Stage::SemiFinal];

    /** Una partita del tabellone del giocatore. */
    private function predicted(string $slot): BracketMatch
    {
        return (new Bracket($this->data()))->match($slot);
    }

    /** Risultato vero di una partita del tabellone. Senza $winner passa chi ha più gol. */
    private function reallyEnds(string $slot, Team $home, Team $away, array $goals, DecidedIn $how = DecidedIn::Regular, ?Team $winner = null): void
    {
        $this->realMatch($slot)->update([
            'home_team_id' => $home->id, 'away_team_id' => $away->id,
            'home_goals' => $goals[0], 'away_goals' => $goals[1], 'decided_in' => $how,
            'winner_team_id' => ($winner ?? ($goals[0] > $goals[1] ? $home : $away))->id,
        ]);
    }

    /** Una squadra che il giocatore non ha nel tabellone. */
    private function outsider(): Team
    {
        $inBracket = (new Bracket($this->data()))->matches()->flatMap(fn ($m) => [$m->home?->id, $m->away?->id])->filter();

        return $this->euro->groups()->with('teams')->get()->flatMap->teams->whereNotIn('id', $inBracket)->first();
    }

    // --- Gironi ---

    public function test_group_points_are_the_sum_of_the_matches(): void
    {
        $this->groupMatch('A-1', [2, 1], [3, 2]); // 24
        $this->groupMatch('A-2', [1, 1], [2, 1]); // 3
        $this->groupMatch('B-1', [2, 0], [2, 0]); // 30

        $this->assertSame(57, $this->score()->groupPoints);
    }

    public function test_group_matches_without_result_or_prediction_give_nothing(): void
    {
        $this->groupMatch('A-1', [0, 0], null);
        $this->groupMatch('A-2', null, [0, 0]);

        $this->assertSame(0, $this->score()->groupPoints);
    }

    public function test_other_entries_do_not_count(): void
    {
        $this->groupMatch('A-1', [2, 0], [2, 0]);
        $other = Entry::create([
            'user_id' => $this->entry->user_id, 'tournament_id' => $this->euro->id, 'name' => 'Altra', 'type' => 'lose',
        ]);

        $this->assertSame(0, (new EntryScore(new EntryStandings($other)))->groupPoints);
    }

    // --- Squadre arrivate al turno ---

    public function test_rules_example_italy_in_the_semifinals_against_other_opponents(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]);

        $this->reallyPlays('Italia', $this->slotOf('1B'));
        $this->assertSame(9, $this->score()->arrivalPoints);

        $this->reallyPlays('Italia', 'QF-1');
        $this->assertSame(9 + 18, $this->score()->arrivalPoints);

        $this->reallyPlays('Italia', 'SF-1');
        $this->assertSame(54, $this->score()->arrivalPoints);
    }

    public function test_group_position_does_not_matter(): void
    {
        $this->predictGroupsWithItalyFirst(); // prima nel pronostico, seconda nella realtà

        $this->reallyPlays('Italia', $this->slotOf('2B'));

        $this->assertSame(9, $this->score()->arrivalPoints);
    }

    public function test_team_that_goes_further_than_predicted_stops_at_the_predicted_round(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16], lostIn: Stage::RoundOf16);

        $this->reallyPlays('Italia', $this->slotOf('1B'));
        $this->reallyPlays('Italia', 'QF-1');

        $this->assertSame(9, $this->score()->arrivalPoints);
    }

    public function test_final_and_third_place_match_are_separate_rounds(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal, Stage::SemiFinal]); // Italia in finale

        $this->reallyPlays('Italia', 'TP');
        $this->assertSame(0, $this->score()->arrivalPoints);

        $this->realMatch('TP')->update(['home_team_id' => null, 'away_team_id' => null]);
        $this->reallyPlays('Italia', 'F');
        $this->assertSame(36, $this->score()->arrivalPoints);
    }

    public function test_third_place_match_gives_36_points(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal, Stage::SemiFinal], lostIn: Stage::SemiFinal);

        $this->reallyPlays('Italia', 'TP');

        $this->assertSame(36, $this->score()->arrivalPoints);
    }

    public function test_incomplete_groups_put_no_team_in_the_bracket(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->reallyPlays('Italia', $this->slotOf('1B'));
        $this->entry->predictions()->where('match_id', $this->realMatch('A-1')->id)->delete();

        $this->assertSame(0, $this->score()->arrivalPoints);
    }

    // --- Partite indovinate ---

    public function test_same_match_in_the_same_round_gives_the_result_points(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]); // tutte 1-0 nei 90', o 0-1
        $m = $this->predicted('QF-1');
        $goals = [$m->prediction->home_goals, $m->prediction->away_goals];

        $this->reallyEnds('QF-1', $m->home, $m->away, $goals);
        $this->assertSame(72, $this->score()->matchPoints);

        $this->reallyEnds('QF-1', $m->home, $m->away, $goals, DecidedIn::ExtraTime);
        $this->assertSame(60, $this->score()->matchPoints);
    }

    public function test_swapped_teams_in_another_slot_are_the_same_match(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16]);
        $m = $this->predicted('R16-1');
        $m->prediction->update(['home_goals' => 2, 'away_goals' => 1, 'winner_team_id' => $m->home->id]);

        $this->reallyEnds('R16-5', $m->away, $m->home, [1, 2]);
        $this->assertSame(36, $this->score()->matchPoints);

        // Stessi numeri ma a squadre invertite: resta solo come finisce.
        $this->reallyEnds('R16-5', $m->away, $m->home, [2, 1]);
        $this->assertSame(6, $this->score()->matchPoints);
    }

    public function test_same_match_in_another_round_gives_nothing(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::Final]);
        $qf = $this->predicted('QF-1');
        $final = $this->predicted('F');

        $this->reallyEnds('SF-1', $qf->home, $qf->away, [1, 0]);
        $this->reallyEnds('TP', $final->home, $final->away, [1, 0]);

        $this->assertSame(0, $this->score()->matchPoints);
    }

    public function test_one_different_team_is_another_match(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16]);

        $this->reallyEnds('R16-1', $this->predicted('R16-1')->home, $this->outsider(), [1, 0]);

        $this->assertSame(0, $this->score()->matchPoints);
        $this->assertSame(9, $this->score()->arrivalPoints);
    }

    public function test_guessed_match_not_played_yet_gives_only_the_arrivals(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16]);
        $m = $this->predicted('R16-1');

        $this->realMatch('R16-1')->update(['home_team_id' => $m->home->id, 'away_team_id' => $m->away->id]);

        $this->assertSame([18, 0], [$this->score()->arrivalPoints, $this->score()->matchPoints]);
    }

    public function test_wrong_team_through_on_penalties_does_not_change_the_match_points(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16]);
        $m = $this->predicted('R16-1');
        $m->prediction->update([
            'home_goals' => 1, 'away_goals' => 1, 'decided_in' => DecidedIn::Penalties, 'winner_team_id' => $m->home->id,
        ]);

        $this->reallyEnds('R16-1', $m->home, $m->away, [1, 1], DecidedIn::Penalties, winner: $m->away);

        $this->assertSame(36, $this->score()->matchPoints);
    }

    // --- Podio ---

    public function test_podium_and_total(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::ThirdPlace, Stage::Final]);
        $final = $this->predicted('F');
        $third = $this->predicted('TP');

        foreach (['F' => $final, 'TP' => $third] as $slot => $m) {
            $this->reallyEnds($slot, $m->home, $m->away, [$m->prediction->home_goals, $m->prediction->away_goals]);
        }

        $score = $this->score();
        $this->assertSame(100 + 50 + 25, $score->podiumPoints);
        $this->assertSame(144 * 2, $score->matchPoints);
        $this->assertSame(36 * 4, $score->arrivalPoints);
        $this->assertSame(175 + 288 + 144, $score->points);
    }

    public function test_each_podium_place_counts_against_any_opponent(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::ThirdPlace, Stage::Final]);
        $final = $this->predicted('F');
        $other = $this->outsider();

        $this->reallyEnds('F', $final->winner(), $other, [1, 0]);
        $this->assertSame(100, $this->score()->podiumPoints);

        $this->reallyEnds('F', $other, $final->loser(), [1, 0]);
        $this->assertSame(50, $this->score()->podiumPoints);

        $this->realMatch('F')->update(['home_team_id' => null, 'away_team_id' => null, 'winner_team_id' => null]);
        $this->reallyEnds('TP', $other, $this->predicted('TP')->winner(), [0, 1]);
        $this->assertSame(25, $this->score()->podiumPoints);
    }

    public function test_finalists_in_the_wrong_order_give_no_podium(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::Final]);
        $final = $this->predicted('F');

        $this->reallyEnds('F', $final->home, $final->away, [1, 1], DecidedIn::Penalties, winner: $final->loser());

        $this->assertSame(0, $this->score()->podiumPoints);
    }

    public function test_without_third_place_match_there_are_no_third_place_points(): void
    {
        $this->realMatch('TP')->delete();
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::Final]);
        $final = $this->predicted('F');

        $this->reallyEnds('F', $final->winner(), $final->loser(), [1, 0]);

        $this->assertSame(150, $this->score()->podiumPoints);
    }

    // --- Partite da ricontrollare ---

    /** Nel pronostico passa l'altra squadra: le partite dopo che l'avevano restano da ricontrollare. */
    private function flipWinner(string $slot): void
    {
        $m = $this->predicted($slot);
        $m->prediction->update([
            'home_goals' => $m->prediction->away_goals, 'away_goals' => $m->prediction->home_goals,
            'winner_team_id' => $m->loser()->id,
        ]);
    }

    /** Nella realtà finisce proprio con i gol del pronostico, tra le squadre che risultano ora. */
    private function reallyEndsAsPredicted(string $slot): void
    {
        $m = $this->predicted($slot);
        $this->reallyEnds($slot, $m->home, $m->away, [$m->prediction->home_goals, $m->prediction->away_goals]);
    }

    public function test_stale_match_gives_no_match_points_but_its_teams_did_arrive(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]);
        $before = $this->predicted('QF-1');
        $this->flipWinner('R16-1'); // cambia l'avversaria dell'Italia nei quarti
        $this->assertSame(BracketStatus::Stale, $this->predicted('QF-1')->status);

        // La sfida che risulta ora: contano solo le due squadre arrivate ai quarti.
        $this->reallyEndsAsPredicted('QF-1');
        $this->assertSame([36, 0], [$this->score()->arrivalPoints, $this->score()->matchPoints]);

        // La sfida per cui era il pronostico salvato: conta solo l'Italia.
        $this->reallyEnds('QF-1', $before->home, $before->away, [$before->prediction->home_goals, $before->prediction->away_goals]);
        $this->assertSame([18, 0], [$this->score()->arrivalPoints, $this->score()->matchPoints]);
    }

    public function test_teams_sent_through_by_a_stale_match_give_nothing_in_the_next_rounds(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::ThirdPlace, Stage::Final]); // Italia campione
        $semi = $this->predicted('SF-1');
        $final = $this->predicted('F');
        $third = $this->predicted('TP');
        $this->flipWinner('R16-1'); // QF-1 da ricontrollare: l'Italia si ferma ai quarti

        $this->reallyEnds('SF-1', $semi->home, $semi->away, [1, 0]);
        $this->assertSame([27, 0], [$this->score()->arrivalPoints, $this->score()->matchPoints]); // solo l'altra semifinalista

        // Finali giocate come nel pronostico di prima: resta solo chi arriva in finale dall'altra semifinale.
        $this->reallyEnds('F', $final->home, $final->away, [1, 0]);
        $this->reallyEnds('TP', $third->home, $third->away, [1, 0]);

        $score = $this->score();
        $this->assertSame(27 + 36 + 36, $score->arrivalPoints);
        $this->assertSame([0, 0], [$score->matchPoints, $score->podiumPoints]);
    }

    public function test_stale_final_gives_the_arrivals_but_no_podium(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::Final]); // Italia campione
        $this->flipWinner('SF-2'); // cambia l'avversaria in finale
        $this->assertSame(BracketStatus::Stale, $this->predicted('F')->status);

        $this->reallyEndsAsPredicted('F');

        $score = $this->score();
        $this->assertSame([72, 0, 0], [$score->arrivalPoints, $score->matchPoints, $score->podiumPoints]);
    }

    public function test_changing_a_group_makes_the_round_of_16_stale(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]);
        $old = $this->predicted('R16-1');
        $this->assertSame('Germania', $old->home->name);

        // Ora il girone A lo vince la Svizzera.
        foreach ($this->euro->groups()->where('name', 'A')->first()->matches()->with(['homeTeam', 'awayTeam'])->get() as $m) {
            $this->entry->predictions()->where('match_id', $m->id)->update([
                'home_goals' => $m->homeTeam->name === 'Svizzera' ? 1 : 0,
                'away_goals' => $m->awayTeam->name === 'Svizzera' ? 1 : 0,
            ]);
        }
        $this->assertSame('Svizzera', $this->predicted('R16-1')->home->name);
        $this->assertSame(BracketStatus::Stale, $this->predicted('R16-1')->status);

        $this->reallyEndsAsPredicted('R16-1');
        $this->assertSame([18, 0], [$this->score()->arrivalPoints, $this->score()->matchPoints]);

        // Ai quarti non ci porta nessuno.
        $this->realMatch('QF-1')->update(['home_team_id' => $this->team('Svizzera')->id, 'away_team_id' => $old->winner()->id]);
        $this->assertSame(18, $this->score()->arrivalPoints);
    }

    public function test_stale_match_is_worth_the_same_as_an_empty_one(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([...self::UP_TO_SEMIFINALS, Stage::ThirdPlace, Stage::Final]);
        foreach (['R16-1', 'QF-1', 'SF-1', 'F', 'TP'] as $slot) {
            $this->reallyEndsAsPredicted($slot);
        }
        $this->flipWinner('R16-1');
        $stale = $this->score();

        $this->predicted('QF-1')->prediction->delete();
        $empty = $this->score();

        $this->assertSame(
            [$stale->arrivalPoints, $stale->matchPoints, $stale->podiumPoints, $stale->points],
            [$empty->arrivalPoints, $empty->matchPoints, $empty->podiumPoints, $empty->points],
        );
        $this->assertGreaterThan(0, $stale->points);
    }

    public function test_points_come_back_when_the_teams_are_the_same_again(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]);
        $this->reallyEndsAsPredicted('QF-1');
        $this->assertSame(72, $this->score()->matchPoints);

        $this->flipWinner('R16-1');
        $this->assertSame(0, $this->score()->matchPoints);

        $this->flipWinner('R16-1');
        $this->assertSame(72, $this->score()->matchPoints);
    }

    // --- Spareggi ---

    public function test_counts_exact_results_and_outcomes_of_groups_and_guessed_matches(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16]);
        $this->assertSame([0, 0], [$this->score()->exactCount, $this->score()->outcomesCount]);

        // Gironi (pronostici 0-0): un risultato esatto, un solo esito, uno sbagliato.
        $this->groupMatch('A-1', null, [0, 0]);
        $this->groupMatch('A-2', null, [2, 2]);
        $this->groupMatch('A-3', null, [1, 0]);
        $this->assertSame([1, 2], [$this->score()->exactCount, $this->score()->outcomesCount]);

        // Ottavi: esatto anche se finisce ai supplementari, e una sfida diversa che non conta.
        $guessed = $this->predicted('R16-1');
        $this->reallyEnds('R16-1', $guessed->home, $guessed->away, [1, 0], DecidedIn::ExtraTime);
        $this->reallyEnds('R16-2', $this->predicted('R16-2')->home, $this->outsider(), [1, 0]);
        $this->assertSame([2, 3], [$this->score()->exactCount, $this->score()->outcomesCount]);
    }

    public function test_stale_match_does_not_count_for_the_tiebreakers(): void
    {
        $this->predictGroupsWithItalyFirst();
        $this->predictRounds([Stage::RoundOf16, Stage::QuarterFinal]);
        $this->flipWinner('R16-1');
        $this->reallyEndsAsPredicted('QF-1');

        $this->assertSame([0, 0], [$this->score()->exactCount, $this->score()->outcomesCount]);
    }
}
