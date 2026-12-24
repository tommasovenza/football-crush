<?php

namespace App\Http\Controllers;

use App\Models\Tournament;
use App\Support\RealQualifiers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/** Squadre vere degli ottavi: calcolate dai gironi, confermate dall'admin. */
class AdminQualifiersController extends Controller
{
    public function show()
    {
        $qualifiers = $this->qualifiers();

        return view('admin.qualifiers', [
            'qualifiers' => $qualifiers,
            'tournament' => $qualifiers->tournament,
            'doubts' => $qualifiers->computed ? $qualifiers->standings->doubts() : [],
        ]);
    }

    public function update(Request $request)
    {
        $qualifiers = $this->qualifiers();
        $page = redirect()->route('admin.qualifiers.show');

        if (! $qualifiers->computed) {
            return $page->withErrors(['outdated' => 'I gironi non sono completi: non è stato salvato niente.']);
        }

        if ($request->input('fingerprint') !== $qualifiers->fingerprint()) {
            return $page->withErrors(['outdated' => 'Nel frattempo i gironi sono cambiati: non è stato salvato niente. Ricontrolla e conferma di nuovo.']);
        }

        $validator = Validator::make($request->all(), ['teams' => ['required', 'array']]);
        $sent = is_array($request->input('teams')) ? $request->input('teams') : [];
        $teams = [];

        $validator->after(function ($validator) use ($qualifiers, $sent, &$teams) {
            foreach ($qualifiers->matches as $match) {
                foreach ([$match->home_source, $match->away_source] as $source) {
                    $team = $qualifiers->candidates($source)->first(fn ($t) => (string) $t->id === (string) (is_scalar($sent[$source] ?? null) ? $sent[$source] : ''));

                    if (! $team) {
                        $validator->errors()->add("teams.$source", 'Scegli una squadra.');
                    } elseif (in_array($team->id, $teams, true)) {
                        $validator->errors()->add("teams.$source", "{$team->name} è già in un'altra partita.");
                    } else {
                        $teams[$source] = $team->id;
                    }
                }

                $changed = isset($teams[$match->home_source], $teams[$match->away_source])
                    && [$teams[$match->home_source], $teams[$match->away_source]] !== [$match->home_team_id, $match->away_team_id];

                if ($match->isPlayed() && $changed) {
                    $validator->errors()->add("teams.{$match->home_source}", 'Questa partita ha già un risultato: prima toglilo, poi cambia le squadre.');
                }
            }
        });

        if ($validator->fails()) {
            return $page->withErrors($validator)->withInput();
        }

        $qualifiers->confirm($teams);

        return $page->with('confirmed', true);
    }

    private function qualifiers(): RealQualifiers
    {
        $tournament = Tournament::active() ?? abort(404);
        $qualifiers = new RealQualifiers($tournament);
        abort_if($qualifiers->matches->isEmpty(), 404);

        return $qualifiers;
    }
}
