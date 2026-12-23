<?php

namespace Tests\Unit;

use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Support\MatchScore;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Punti di una partita: tabelle ed esempi di docs/regolamento.md. */
class MatchScoreTest extends TestCase
{
    /** Pronostico, risultato vero, punti, esito indovinato, risultato esatto. */
    public static function groupMatches(): array
    {
        return [
            'regolamento: 2-1, finisce 3-2' => [[2, 1], [3, 2], 24, true, false],
            'regolamento: 1-1, finisce 2-1' => [[1, 1], [2, 1], 3, false, false],
            'regolamento: 2-0, finisce 2-0' => [[2, 0], [2, 0], 30, true, true],
            'solo esito' => [[1, 0], [4, 2], 18, true, false],
            'esito e gol di una squadra' => [[2, 0], [3, 0], 21, true, false],
            'pareggio con altri gol' => [[0, 0], [2, 2], 24, true, false],
            'pareggio esatto' => [[1, 1], [1, 1], 30, true, true],
            'risultato rovesciato' => [[2, 1], [1, 2], 0, false, false],
            'niente di giusto' => [[3, 0], [1, 2], 0, false, false],
        ];
    }

    #[DataProvider('groupMatches')]
    public function test_group_match(array $predicted, array $actual, int $points, bool $outcome, bool $exact): void
    {
        $score = new MatchScore(...$predicted, ...$actual);

        $this->assertSame([$points, $outcome, $exact], [$score->points, $score->outcome, $score->exact]);
    }

    /** Turno, massimo della tabella "Partite indovinate". */
    public static function knockoutStages(): array
    {
        return [
            'ottavi' => [Stage::RoundOf16, 36],
            'quarti' => [Stage::QuarterFinal, 72],
            'semifinali' => [Stage::SemiFinal, 108],
            'finale 3° posto' => [Stage::ThirdPlace, 144],
            'finale' => [Stage::Final, 144],
        ];
    }

    #[DataProvider('knockoutStages')]
    public function test_maximum_of_each_knockout_round(Stage $stage, int $max): void
    {
        foreach ([[2, 1, DecidedIn::Regular], [2, 1, DecidedIn::ExtraTime], [1, 1, DecidedIn::Penalties]] as [$home, $away, $how]) {
            $this->assertSame($max, (new MatchScore($home, $away, $home, $away, $stage, $how, $how))->points);
        }
    }

    public function test_wrong_way_of_ending_loses_only_the_six_points(): void
    {
        $score = new MatchScore(2, 1, 2, 1, Stage::QuarterFinal, DecidedIn::Regular, DecidedIn::ExtraTime);

        $this->assertSame(60, $score->points); // 30 × 2
        $this->assertTrue($score->exact);
    }

    public function test_way_of_ending_counts_even_with_the_wrong_outcome(): void
    {
        $score = new MatchScore(1, 0, 2, 3, Stage::SemiFinal, DecidedIn::ExtraTime, DecidedIn::ExtraTime);

        $this->assertSame(18, $score->points); // 6 × 3
        $this->assertFalse($score->outcome);
    }

    public function test_unknown_way_of_ending_gives_nothing(): void
    {
        $this->assertSame(30, (new MatchScore(1, 0, 1, 0, Stage::RoundOf16))->points);
    }

    public function test_way_of_ending_is_ignored_in_the_groups(): void
    {
        $this->assertSame(30, (new MatchScore(1, 0, 1, 0, Stage::Group, DecidedIn::Regular, DecidedIn::Regular))->points);
    }
}
