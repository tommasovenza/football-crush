<?php

namespace Tests\Unit;

use App\Enums\Tiebreaker;
use App\Support\GroupStandings;
use Illuminate\Support\Collection;
use PHPUnit\Framework\TestCase;

class GroupStandingsTest extends TestCase
{
    private function teams(array $teams): Collection
    {
        return collect($teams)->map(fn ($t) => (object) [
            'id' => $t[0], 'name' => $t[1], 'fifa_ranking' => $t[2] ?? null,
        ]);
    }

    private function score(int $home, int $away, int $homeGoals, int $awayGoals): array
    {
        return ['home' => $home, 'away' => $away, 'home_goals' => $homeGoals, 'away_goals' => $awayGoals];
    }

    private function names(array $rows): array
    {
        return array_map(fn ($row) => $row['team']->name, $rows);
    }

    private function row(array $rows, string $name): array
    {
        return collect($rows)->first(fn ($row) => $row['team']->name === $name);
    }

    public function test_points_goal_difference_and_goals_scored(): void
    {
        $teams = $this->teams([[1, 'Italia'], [2, 'Spagna'], [3, 'Croazia'], [4, 'Albania']]);
        $rows = (new GroupStandings($teams, [
            $this->score(1, 4, 2, 1), // Italia - Albania 2-1
            $this->score(2, 3, 3, 0), // Spagna - Croazia 3-0
            $this->score(1, 2, 1, 1), // Italia - Spagna 1-1
            $this->score(3, 4, 2, 2), // Croazia - Albania 2-2
        ], Tiebreaker::fifa()))->rows();

        $this->assertSame(['Spagna', 'Italia', 'Albania', 'Croazia'], $this->names($rows));

        $this->assertSame(
            ['played' => 2, 'won' => 1, 'drawn' => 1, 'lost' => 0, 'goals_for' => 4, 'goals_against' => 1, 'goal_difference' => 3, 'points' => 4],
            array_diff_key($this->row($rows, 'Spagna'), ['team' => 1]),
        );
        $this->assertSame(4, $this->row($rows, 'Italia')['points']);
        $this->assertSame(1, $this->row($rows, 'Italia')['goal_difference']);
        $this->assertSame(-3, $this->row($rows, 'Croazia')['goal_difference']);
    }

    public function test_goals_scored_breaks_a_tie_on_points_and_goal_difference(): void
    {
        $teams = $this->teams([[1, 'Alfa'], [2, 'Beta'], [3, 'Gamma']]);
        $rows = (new GroupStandings($teams, [
            $this->score(1, 3, 1, 0), // Alfa batte Gamma 1-0
            $this->score(2, 3, 3, 2), // Beta batte Gamma 3-2
        ], Tiebreaker::fifa()))->rows();

        // Alfa e Beta: 3 punti, +1. Beta ha segnato di più.
        $this->assertSame(['Beta', 'Alfa', 'Gamma'], $this->names($rows));
    }

    /**
     * Tre squadre a 6 punti che si battono a vicenda; tutte battono Delta.
     * Gamma batte Alfa 3-0, Alfa batte Beta 1-0, Beta batte Gamma 1-0.
     * Differenza reti totale: Gamma +3, Alfa +2, Beta +1.
     * Negli scontri diretti: Gamma +2, Beta 0, Alfa -2.
     */
    private function threeWayTie(array $criteria): array
    {
        $teams = $this->teams([[1, 'Alfa'], [2, 'Beta'], [3, 'Gamma'], [4, 'Delta']]);

        return (new GroupStandings($teams, [
            $this->score(1, 2, 1, 0),
            $this->score(2, 3, 1, 0),
            $this->score(3, 1, 3, 0),
            $this->score(1, 4, 4, 0),
            $this->score(2, 4, 1, 0),
            $this->score(3, 4, 1, 0),
        ], $criteria))->rows();
    }

    public function test_three_way_tie_with_fifa_criteria_uses_overall_goal_difference(): void
    {
        $rows = $this->threeWayTie(Tiebreaker::fifa());

        $this->assertSame(['Gamma', 'Alfa', 'Beta', 'Delta'], $this->names($rows));
        $this->assertSame([6, 6, 6, 0], array_column($rows, 'points'));
    }

    public function test_three_way_tie_with_uefa_criteria_uses_head_to_head(): void
    {
        $rows = $this->threeWayTie(Tiebreaker::uefa());

        $this->assertSame(['Gamma', 'Beta', 'Alfa', 'Delta'], $this->names($rows));
    }

    public function test_uefa_head_to_head_is_reapplied_to_the_teams_still_tied(): void
    {
        // Alfa, Beta, Gamma a 6 punti, si battono a vicenda (Alfa-Beta 1-0,
        // Gamma-Alfa 2-1, Beta-Gamma 2-1). Tra le tre: stessi punti e stessa
        // differenza reti, Gamma ha più gol (3 contro 2 e 2) e passa davanti.
        // Alfa e Beta restano pari: si riparte dallo scontro diretto tra loro,
        // vinto da Alfa, anche se Beta ha una differenza reti totale migliore.
        $teams = $this->teams([[1, 'Alfa'], [2, 'Beta'], [3, 'Gamma'], [4, 'Delta']]);
        $results = [
            $this->score(1, 2, 1, 0),
            $this->score(3, 1, 2, 1),
            $this->score(2, 3, 2, 1),
            $this->score(1, 4, 1, 0),
            $this->score(2, 4, 4, 0),
            $this->score(3, 4, 1, 0),
        ];

        $uefa = (new GroupStandings($teams, $results, Tiebreaker::uefa()))->rows();
        $this->assertSame(['Gamma', 'Alfa', 'Beta', 'Delta'], $this->names($uefa));

        // Con i criteri FIFA vale prima la differenza reti totale.
        $fifa = (new GroupStandings($teams, $results, Tiebreaker::fifa()))->rows();
        $this->assertSame(['Beta', 'Gamma', 'Alfa', 'Delta'], $this->names($fifa));
    }

    public function test_uefa_head_to_head_uses_all_its_criteria_before_starting_again(): void
    {
        // Girone E degli Europei 2024: tutte a 4 punti. Romania e Belgio hanno +1, ma la
        // Romania ha più gol (4 contro 2) ed è prima, anche se ha perso con il Belgio.
        $teams = $this->teams([[1, 'Belgio'], [2, 'Slovacchia'], [3, 'Romania'], [4, 'Ucraina']]);
        $standings = new GroupStandings($teams, [
            $this->score(1, 2, 0, 1), $this->score(3, 4, 3, 0), $this->score(1, 3, 2, 0),
            $this->score(2, 4, 1, 2), $this->score(4, 1, 0, 0), $this->score(2, 3, 1, 1),
        ], Tiebreaker::uefa());

        $this->assertSame(['Romania', 'Belgio', 'Slovacchia', 'Ucraina'], $this->names($standings->rows()));
        $this->assertSame([], $standings->ties());
    }

    public function test_ties_solved_only_by_the_fallback_are_reported(): void
    {
        $teams = $this->teams([[1, 'Alfa'], [2, 'Beta'], [3, 'Gamma']]);
        $standings = new GroupStandings($teams, [
            $this->score(1, 2, 1, 1), $this->score(3, 1, 1, 0), $this->score(3, 2, 1, 0),
        ], Tiebreaker::uefa());

        $this->assertSame(['Gamma', 'Alfa', 'Beta'], $this->names($standings->rows()));
        $this->assertSame([[1, 2]], $standings->ties());
    }

    public function test_fallback_is_fifa_ranking_then_alphabetical(): void
    {
        $teams = $this->teams([[1, 'Zambia', null], [2, 'Austria', null], [3, 'Uruguay', 15], [4, 'Brasile', 5]]);
        $rows = (new GroupStandings($teams, [], Tiebreaker::fifa()))->rows();

        $this->assertSame(['Brasile', 'Uruguay', 'Austria', 'Zambia'], $this->names($rows));
        $this->assertSame([0, 0, 0, 0], array_column($rows, 'played'));
    }
}
