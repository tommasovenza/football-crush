<?php

namespace App\Http\Controllers;

use App\Enums\BracketRound;
use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Models\FootballMatch;
use App\Models\Group;
use App\Models\Tournament;
use App\Support\RealBracket;
use App\Support\RealQualifiers;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/** Risultati delle partite. L'accesso è controllato dalle rotte: middleware auth e can:admin. */
class AdminMatchController extends Controller
{
    /** Tutte le partite del torneo attivo: una scheda per girone, poi una per turno. */
    public function index()
    {
        $tournament = Tournament::active();

        $matches = $tournament?->matches()
            ->with(['homeTeam', 'awayTeam'])
            ->orderBy('kickoff_at')
            ->orderBy('id')
            ->get() ?? collect();

        $groups = $tournament?->groups ?? collect();
        $byGroup = $matches->where('stage', Stage::Group)->groupBy('group_id');

        $tabs = $groups->toBase()
            ->map(fn (Group $group) => [
                'id' => 'girone-'.$group->name,
                'label' => $group->name,
                'title' => 'Girone '.$group->name,
                'matches' => $byGroup->get($group->id, collect()),
            ])
            ->concat(collect(BracketRound::cases())->map(fn (BracketRound $round) => [
                'id' => $round->value,
                'label' => $round === BracketRound::SemiFinals ? 'Semi' : $round->label(),
                'title' => $round->label(),
                'matches' => $matches->filter(fn (FootballMatch $m) => in_array($m->stage, $round->stages(), true)),
            ]))
            ->filter(fn (array $tab) => $tab['matches']->isNotEmpty())
            ->map(fn (array $tab) => $tab + ['missing' => $tab['matches']->filter->needsResult()->count()])
            ->values();

        return view('admin.matches.index', [
            'tournament' => $tournament,
            'tabs' => $tabs,
            'missing' => $tabs->sum('missing'),
            'qualifiersStatus' => $tournament ? (new RealQualifiers($tournament))->status : null,
        ]);
    }

    /** Modulo per inserire o correggere un risultato. */
    public function show(FootballMatch $match)
    {
        $this->abortUnlessEditable($match);

        return view('admin.matches.show', ['match' => $match->load(['homeTeam', 'awayTeam', 'group'])]);
    }

    /** I punti e le classifiche si calcolano a ogni lettura: qui basta salvare. */
    public function update(Request $request, FootballMatch $match)
    {
        $this->abortUnlessEditable($match);

        $goals = $request->validate([
            'home' => ['required', 'integer', 'between:0,20'],
            'away' => ['required', 'integer', 'between:0,20'],
        ], [
            'required' => 'Metti i gol.',
            'integer' => 'I gol devono essere un numero intero.',
            'between' => 'I gol vanno da 0 a 20.',
        ]);
        [$home, $away] = [(int) $goals['home'], (int) $goals['away']];

        $message = "{$this->name($match)} $home-$away: salvato";

        if ($match->stage->isKnockout()) {
            [$winnerId, $decidedIn] = $this->ending($request, $match, $home, $away);
            $bracket = new RealBracket($match->tournament);
            $this->failIfBlocked($bracket, $match, $winnerId);
            $bracket->record($match, $home, $away, $decidedIn, $winnerId);

            $winner = $winnerId === $match->home_team_id ? $match->homeTeam : $match->awayTeam;
            $message .= ($match->stage->isFinal() ? ', vince ' : ', passa ').$winner->name;
        } else {
            $match->update(['home_goals' => $home, 'away_goals' => $away]);
        }

        return $this->backToList($match, $message);
    }

    /** Toglie il risultato: la partita torna da giocare. */
    public function destroy(FootballMatch $match)
    {
        $this->abortUnlessEditable($match);

        if ($match->stage->isKnockout()) {
            $bracket = new RealBracket($match->tournament);
            $this->failIfBlocked($bracket, $match, null);
            $bracket->clear($match);
        } else {
            $match->update(['home_goals' => null, 'away_goals' => null]);
        }

        return $this->backToList($match, "{$this->name($match)}: risultato tolto");
    }

    /**
     * Chi passa e come finisce: con un pareggio al 120' si va ai rigori e si
     * sceglie chi passa, con una vittoria si sceglie quando arriva.
     *
     * @return array{int, DecidedIn}
     */
    private function ending(Request $request, FootballMatch $match, int $home, int $away): array
    {
        $teams = [$match->home_team_id, $match->away_team_id];

        if ([$request->integer('home_team'), $request->integer('away_team')] !== $teams) {
            throw ValidationException::withMessages(['outdated' => 'Nel frattempo le squadre di questa partita sono cambiate: non è stato salvato niente. Ricontrolla e salva di nuovo.']);
        }

        if ($home === $away) {
            $verb = $match->stage->isFinal() ? 'vince' : 'passa';
            $request->validate(['winner' => ['required', Rule::in($teams)]], ['winner.*' => "Pareggio: scegli chi $verb ai rigori."]);

            return [$request->integer('winner'), DecidedIn::Penalties];
        }

        $request->validate(
            ['decided_in' => ['required', Rule::in([DecidedIn::Regular->value, DecidedIn::ExtraTime->value])]],
            ['decided_in.*' => "Scegli se la vittoria arriva nei 90' o ai supplementari."],
        );

        return [$home > $away ? $teams[0] : $teams[1], DecidedIn::from($request->input('decided_in'))];
    }

    /** Cambiare chi passa non deve toccare di nascosto una partita già giocata. */
    private function failIfBlocked(RealBracket $bracket, FootballMatch $match, ?int $winnerId): void
    {
        $blocking = $bracket->blockedBy($match, $winnerId);

        if ($blocking->isNotEmpty()) {
            $names = $blocking->map(fn (FootballMatch $m) => "{$this->name($m)} ({$m->stage->label()})")->join(', ', ' e ');
            throw ValidationException::withMessages(['blocked' => "Non è stato salvato niente. Così cambia chi va avanti, ma il turno dopo è già giocato. Prima togli il risultato di: $names."]);
        }
    }

    /** Senza squadre non c'è risultato. */
    private function abortUnlessEditable(FootballMatch $match): void
    {
        abort_unless($match->hasTeams(), 404);
    }

    private function name(FootballMatch $match): string
    {
        return "{$match->homeTeam->name}–{$match->awayTeam->name}";
    }

    /** L'avviso appare dentro la scheda, perché la pagina si riapre lì. */
    private function backToList(FootballMatch $match, string $message)
    {
        return redirect(route('admin.matches.index').'#'.$match->adminTab())
            ->with('match_saved', ['tab' => $match->adminTab(), 'message' => $message]);
    }
}
