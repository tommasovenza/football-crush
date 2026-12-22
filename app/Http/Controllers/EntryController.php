<?php

namespace App\Http\Controllers;

use App\Exceptions\TooManyEntriesException;
use App\Http\Requests\StoreEntryRequest;
use App\Models\Entry;
use App\Models\Tournament;

class EntryController extends Controller
{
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

        // Il passo 3 porterà a "I miei pronostici".
        return redirect('/landing-page')->with('message', 'Pronostico creato!');
    }
}
