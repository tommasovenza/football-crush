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
use App\Support\Bracket;
use App\Support\EntryStandings;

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

        $data = new EntryStandings($entry->load('tournament'));

        return view('entries.groups', [
            'entry' => $entry,
            'groups' => $data->groups,
            'predictions' => $data->predictions,
            'standings' => $data->standings,
            'locked' => ! $entry->tournament->predictionsEditable(),
        ]);
    }

    /** Riepilogo: le classifiche di tutti i gironi del pronostico e chi passa. */
    public function summary(Entry $entry)
    {
        abort_unless($entry->user_id === auth()->id(), 403);

        $data = new EntryStandings($entry->load('tournament'));

        return view('entries.summary', [
            'entry' => $entry,
            'data' => $data,
            'thirds' => $entry->tournament->best_thirds > 0 ? $data->rankedThirds() : [],
            'qualifiedThirds' => $data->qualifiedThirdGroups(),
        ]);
    }

    /** Tabellone: per ora gli ottavi costruiti dalle classifiche del pronostico. */
    public function bracket(Entry $entry)
    {
        abort_unless($entry->user_id === auth()->id(), 403);

        $data = new EntryStandings($entry->load('tournament'));

        if (! $data->isComplete()) {
            return redirect()->route('entries.summary', $entry)
                ->with('message', 'Completa tutti i gironi per vedere il tabellone.');
        }

        return view('entries.bracket', [
            'entry' => $entry,
            'roundOf16' => (new Bracket($data))->roundOf16(),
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
}
