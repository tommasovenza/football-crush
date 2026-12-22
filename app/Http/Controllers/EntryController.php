<?php

namespace App\Http\Controllers;

use App\Enums\Stage;
use App\Exceptions\TooManyEntriesException;
use App\Http\Requests\StoreEntryRequest;
use App\Models\Entry;
use App\Models\Tournament;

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
            ->orderBy('name')
            ->get();

        $predictions = $entry->predictions()->get()->keyBy('match_id');

        return view('entries.groups', [
            'entry' => $entry->load('tournament'),
            'groups' => $groups,
            'predictions' => $predictions,
        ]);
    }
}
