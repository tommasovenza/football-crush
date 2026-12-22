<?php

namespace App\Enums;

/**
 * Criteri di spareggio nella classifica di un girone.
 * Il torneo ne salva l'ordine in tournaments.tiebreakers.
 * Dopo l'ultimo criterio valgono sempre: ranking FIFA, poi ordine alfabetico.
 */
enum Tiebreaker: string
{
    case Points = 'points';
    case GoalDifference = 'goal_difference';
    case GoalsScored = 'goals_scored';
    case HeadToHeadPoints = 'h2h_points';
    case HeadToHeadGoalDifference = 'h2h_goal_difference';
    case HeadToHeadGoalsScored = 'h2h_goals_scored';

    /** Ordine FIFA (Mondiali). Il fair play non c'è: non registriamo i cartellini. */
    public static function fifa(): array
    {
        return [
            self::Points,
            self::GoalDifference,
            self::GoalsScored,
            self::HeadToHeadPoints,
            self::HeadToHeadGoalDifference,
            self::HeadToHeadGoalsScored,
        ];
    }

    /** Ordine UEFA (Europei): prima gli scontri diretti. */
    public static function uefa(): array
    {
        return [
            self::Points,
            self::HeadToHeadPoints,
            self::HeadToHeadGoalDifference,
            self::HeadToHeadGoalsScored,
            self::GoalDifference,
            self::GoalsScored,
        ];
    }
}
