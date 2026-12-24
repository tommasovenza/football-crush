<?php

namespace App\Http\Controllers;

use App\Enums\Stage;
use App\Models\Tournament;
use App\Support\Leaderboard;
use App\Support\RealStandings;

/** Pagine visibili senza login. */
class PublicController extends Controller
{
    public function rules()
    {
        $tournament = Tournament::active()?->loadCount('groups');

        return view('public.rules', ['tournament' => $tournament]);
    }

    public function privacy()
    {
        return view('public.privacy', [
            'email' => config('football.privacy_email'),
            'sessionHours' => max(1, (int) round(config('session.lifetime') / 60)),
        ]);
    }

    public function tournament()
    {
        $tournament = Tournament::active();

        if (! $tournament) {
            return view('public.tournament', ['tournament' => null]);
        }

        $real = new RealStandings($tournament);
        $groups = $real->groups;
        $standings = $real->standings;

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
}
