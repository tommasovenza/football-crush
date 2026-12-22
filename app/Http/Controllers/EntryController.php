<?php

namespace App\Http\Controllers;

use App\Enums\Stage;
use App\Exceptions\TooManyEntriesException;
use App\Http\Requests\StoreEntryRequest;
use App\Models\Entry;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Tournament;
use App\Support\GroupStandings;

class EntryController extends Controller
{
    public function index()
    {
        $entries = auth()->user()->entries()
            ->with(['tournament' => fn ($q) => $q->withCount('matches')])
            ->withCount('predictions')
            ->latest()
            ->get()
            ->groupBy('tournament_id');

        $canCreate = Tournament::acceptingEntries()->exists();

        return view('entries.index', ['entriesByTournament' => $entries, 'max' => Entry::MAX_PER_USER, 'canCreate' => $canCreate]);
    }

    public function create()
    {
        $tournaments = Tournament::acceptingEntries()->orderBy('name')->get();

        $counts = Entry::where('user_id', auth()->id())
            ->selectRaw('tournament_id, count(*) as total')
            ->groupBy('tournament_id')
            ->pluck('total', 'tournament_id');

        return view('entries.create', [
            'tournaments' => $tournaments,
            'counts' => $counts,
            'max' => Entry::MAX_PER_USER,
        ]);
    }

    public function store(StoreEntryRequest $request)
    {
        try {
            $request->user()->entries()->create($request->validated());
        } catch (TooManyEntriesException) {
            // Due richieste quasi simultanee: il controllo del model è l'ultima difesa.
            return back()->withInput()->withErrors(['tournament_id' => 'Hai già '.Entry::MAX_PER_USER.' schedine per questo torneo.']);
        }

        return redirect()->route('entries.index')->with('message', 'Pronostico creato!');
    }

    public function groups(Entry $entry)
    {
        abort_unless($entry->user_id === auth()->id(), 403);

        $groups = $entry->tournament->groups()
            ->with(['matches' => fn ($q) => $q->where('stage', Stage::Group)
                ->with(['homeTeam', 'awayTeam'])
                ->orderBy('kickoff_at')])
            ->with('teams')
            ->orderBy('name')
            ->get();

        $predictions = $entry->predictions()->get()->keyBy('match_id');

        $standings = $groups->mapWithKeys(fn (Group $group) => [
            $group->id => $this->standings($group, $predictions, $entry->tournament),
        ]);

        return view('entries.groups', [
            'entry' => $entry->load('tournament'),
            'groups' => $groups,
            'predictions' => $predictions,
            'standings' => $standings,
            'locked' => ! $entry->tournament->predictionsEditable(),
        ]);
    }

    /**
     * Salva i pronostici di un girone. Una partita con entrambi i campi vuoti
     * viene tolta dai pronostici; con un solo campo pieno è un errore.
     */
    public function saveGroup(Request $request, Entry $entry, Group $group)
    {
        abort_unless($entry->user_id === auth()->id(), 403);
        abort_unless($group->tournament_id === $entry->tournament_id, 404);

        $anchor = route('entries.groups', $entry).'#girone-'.$group->name;

        if (! $entry->tournament->predictionsEditable()) {
            return redirect($anchor)->withErrors(['locked' => 'I pronostici sono chiusi: il torneo è già iniziato.'], 'group'.$group->id);
        }

        $matchIds = $group->matches()->where('stage', Stage::Group)->pluck('id');

        $rules = ['predictions' => ['required', 'array']];
        foreach ($matchIds as $id) {
            $rules["predictions.$id.home"] = ['nullable', 'integer', 'between:0,20', "required_with:predictions.$id.away"];
            $rules["predictions.$id.away"] = ['nullable', 'integer', 'between:0,20', "required_with:predictions.$id.home"];
        }

        $validator = Validator::make($request->all(), $rules, [
            'between' => 'I gol vanno da 0 a 20.',
            'integer' => 'I gol devono essere un numero intero.',
            'required_with' => 'Metti i gol di entrambe le squadre.',
        ]);

        if ($validator->fails()) {
            return redirect($anchor)->withErrors($validator, 'group'.$group->id)->withInput();
        }

        $input = $validator->validated()['predictions'];

        foreach ($matchIds as $id) {
            $home = $input[$id]['home'] ?? null;
            $away = $input[$id]['away'] ?? null;

            if ($home === null && $away === null) {
                $entry->predictions()->where('match_id', $id)->delete();
                continue;
            }

            $entry->predictions()->updateOrCreate(
                ['match_id' => $id],
                ['home_goals' => (int) $home, 'away_goals' => (int) $away],
            );
        }

        return redirect($anchor)->with('saved_group', $group->id);
    }

    /** Classifica del girone secondo i pronostici della schedina; vuota se il girone non ha squadre. */
    private function standings(Group $group, $predictions, Tournament $tournament): array
    {
        if ($group->teams->isEmpty()) {
            return [];
        }

        $results = $group->matches
            ->filter(fn ($match) => $match->home_team_id && $match->away_team_id && $predictions->has($match->id))
            ->map(fn ($match) => [
                'home' => $match->home_team_id,
                'away' => $match->away_team_id,
                'home_goals' => $predictions[$match->id]->home_goals,
                'away_goals' => $predictions[$match->id]->away_goals,
            ]);

        return (new GroupStandings($group->teams, $results, $tournament->tiebreakers ?? []))->rows();
    }
}
