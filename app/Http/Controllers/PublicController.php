<?php

namespace App\Http\Controllers;

use App\Enums\Stage;
use App\Models\Group;
use App\Models\Tournament;
use App\Support\GroupStandings;
use App\Support\Leaderboard;

/** Pagine visibili senza login. */
class PublicController extends Controller
{
    public function rules()
    {
        $tournament = Tournament::active()?->loadCount('groups');

        return view('public.rules', ['tournament' => $tournament]);
    }

    public function tournament()
    {
        $tournament = Tournament::active();

        if (! $tournament) {
            return view('public.tournament', ['tournament' => null]);
        }

        $groups = $tournament->groups()
            ->with(['teams', 'matches' => fn ($q) => $q->where('stage', Stage::Group)
                ->with(['homeTeam', 'awayTeam'])
                ->orderBy('kickoff_at')])
            ->get();

        $standings = $groups->mapWithKeys(fn (Group $group) => [$group->id => self::realStandings($group, $tournament)]);

        $knockout = $tournament->matches()
            ->where('stage', '!=', Stage::Group)
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('kickoff_at')
            ->get()
            ->groupBy(fn ($m) => $m->stage->value);

        return view('public.tournament', compact('tournament', 'groups', 'standings', 'knockout'));
    }

    /**
     * Classifica principale e maglia nera. Prima della scadenza non si mostra: i
     * pronostici possono ancora cambiare. Conta la scadenza vera, anche con
     * FOOTBALL_IGNORE_DEADLINE.
     */
    public function leaderboard()
    {
        $tournament = Tournament::active();
        $isOpen = $tournament?->predictionsAreOpen() ?? false;

        return view('public.leaderboard', [
            'tournament' => $tournament,
            'isOpen' => $isOpen,
            'leaderboard' => $tournament && ! $isOpen ? new Leaderboard($tournament) : null,
            'hasResults' => (bool) $tournament?->matches()->whereNotNull('home_goals')->exists(),
        ]);
    }

    /** Classifica reale: solo le partite già giocate. */
    public static function realStandings(Group $group, Tournament $tournament): array
    {
        if ($group->teams->isEmpty()) {
            return [];
        }

        $results = $group->matches
            ->filter(fn ($m) => $m->home_team_id && $m->away_team_id && $m->isPlayed())
            ->map(fn ($m) => [
                'home' => $m->home_team_id, 'away' => $m->away_team_id,
                'home_goals' => $m->home_goals, 'away_goals' => $m->away_goals,
            ]);

        return (new GroupStandings($group->teams, $results, $tournament->tiebreakers ?? []))->rows();
    }
}
