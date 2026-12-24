<?php

namespace App\Http\Controllers;

use App\Enums\BracketRound;
use App\Enums\BracketStatus;
use App\Enums\DecidedIn;
use App\Enums\Stage;
use App\Exceptions\TooManyEntriesException;
use App\Http\Requests\StoreEntryRequest;
use App\Models\Entry;
use App\Models\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Validator as ValidatorInstance;
use App\Models\Tournament;
use App\Support\Bracket;
use App\Support\BracketMatch;
use App\Support\EntryScore;
use App\Support\EntryStandings;

class EntryController extends Controller
{
    public function index()
    {
        $entries = auth()->user()->entries()
            ->with(['tournament' => fn ($q) => $q->withCount('matches')])
            ->withCount('predictions')
            ->latest()
            ->get();

        // Calcolati al volo: le colonne cache di entries non sono scritte.
        $details = $entries->mapWithKeys(function (Entry $entry) {
            $data = new EntryStandings($entry);
            $bracket = new Bracket($data);

            return [$entry->id => [
                'points' => (new EntryScore($data, $bracket))->points,
                'staleCount' => $bracket->staleCount(),
            ]];
        });

        $canCreate = Tournament::acceptingEntries()->exists();

        return view('entries.index', [
            'entriesByTournament' => $entries->groupBy('tournament_id'),
            'details' => $details,
            'max' => Entry::MAX_PER_USER,
            'canCreate' => $canCreate,
        ]);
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
            return back()->withInput()->withErrors(['tournament_id' => 'Hai già '.Entry::MAX_PER_USER.' pronostici per questo torneo.']);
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
            'staleCount' => (new Bracket($data))->staleCount(),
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
            'locked' => ! $entry->tournament->predictionsEditable(),
            'staleCount' => (new Bracket($data))->staleCount(),
        ]);
    }

    /** Tabellone da compilare, turno per turno. */
    public function bracket(Entry $entry)
    {
        abort_unless($entry->user_id === auth()->id(), 403);

        $data = new EntryStandings($entry->load('tournament'));

        if (! $data->isComplete()) {
            return redirect()->route('entries.summary', $entry)
                ->with('message', 'Completa tutti i gironi per vedere il tabellone.');
        }

        $bracket = new Bracket($data);

        return view('entries.bracket', [
            'entry' => $entry,
            'bracket' => $bracket,
            'rounds' => collect(BracketRound::cases())
                ->map(fn (BracketRound $round) => ['round' => $round, 'matches' => $bracket->round($round)])
                ->filter(fn (array $r) => $r['matches']->isNotEmpty())
                ->values(),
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

    /**
     * Salva i pronostici di un turno del tabellone. Le squadre le decide il
     * tabellone: quelle inviate dal form servono solo a capire se la pagina è
     * vecchia. Con i campi vuoti il pronostico viene tolto, ma se la partita è
     * da ricontrollare resta com'era.
     */
    public function saveRound(Request $request, Entry $entry, BracketRound $round)
    {
        abort_unless($entry->user_id === auth()->id(), 403);

        $anchor = route('entries.bracket', $entry).'#'.$round->value;
        $bag = 'round_'.$round->value;

        if (! $entry->tournament->predictionsEditable()) {
            return redirect($anchor)->withErrors(['locked' => 'I pronostici sono chiusi: il torneo è già iniziato.'], $bag);
        }

        $data = new EntryStandings($entry);

        if (! $data->isComplete()) {
            return redirect()->route('entries.summary', $entry)
                ->with('message', 'Completa tutti i gironi per compilare il tabellone.');
        }

        $sent = $request->input('predictions');
        $sent = is_array($sent) ? $sent : [];
        // Solo le partite di questo turno presenti nel form.
        $matches = (new Bracket($data))->round($round)->filter(fn (BracketMatch $m) => isset($sent[$m->match->id]));

        if ($matches->contains(fn (BracketMatch $m) => $this->teamsChanged($m, $sent[$m->match->id]))) {
            // Senza withInput: i gol scritti erano per altre squadre.
            return redirect($anchor)->withErrors([
                'outdated' => 'Nel frattempo le squadre di questo turno sono cambiate: non è stato salvato niente. Ricontrolla e salva di nuovo.',
            ], $bag);
        }

        $validator = $this->roundValidator($request, $matches);

        if ($validator->fails()) {
            return redirect($anchor)->withErrors($validator, $bag)->withInput();
        }

        $input = $validator->validated()['predictions'];

        DB::transaction(function () use ($entry, $matches, $input) {
            foreach ($matches as $m) {
                $this->savePrediction($entry, $m, $input[$m->match->id]);
            }
        });

        return redirect($anchor)->with('saved_round', $round->value);
    }

    /** Il form era per squadre diverse da quelle che risultano ora? */
    private function teamsChanged(BracketMatch $m, mixed $row): bool
    {
        return $m->status === BracketStatus::Waiting
            || (int) data_get($row, 'home_team') !== $m->home->id
            || (int) data_get($row, 'away_team') !== $m->away->id;
    }

    /** @param  Collection<string, BracketMatch>  $matches */
    private function roundValidator(Request $request, Collection $matches): ValidatorInstance
    {
        $rules = ['predictions' => ['required', 'array']];
        foreach ($matches as $m) {
            $key = "predictions.{$m->match->id}";
            $rules["$key.home"] = ['nullable', 'integer', 'between:0,20', "required_with:$key.away"];
            $rules["$key.away"] = ['nullable', 'integer', 'between:0,20', "required_with:$key.home"];
            $rules["$key.winner"] = ['nullable'];
            $rules["$key.decided_in"] = ['nullable'];
        }

        $validator = Validator::make($request->all(), $rules, [
            'between' => 'I gol vanno da 0 a 20.',
            'integer' => 'I gol devono essere un numero intero.',
            'required_with' => 'Metti i gol di entrambe le squadre.',
        ]);

        // La scelta richiesta dipende dal risultato: chi passa ai rigori, oppure quando arriva la vittoria.
        return $validator->after(function ($validator) use ($request, $matches) {
            foreach ($matches as $m) {
                $key = "predictions.{$m->match->id}";
                $row = $request->input($key);

                if (! isset($row['home'], $row['away']) || $validator->errors()->hasAny(["$key.home", "$key.away"])) {
                    continue;
                }

                if ((int) $row['home'] === (int) $row['away']) {
                    if (! in_array($row['winner'] ?? null, [(string) $m->home->id, (string) $m->away->id])) {
                        $validator->errors()->add("$key.winner", 'Pareggio: scegli chi passa ai rigori.');
                    }
                } elseif (! in_array($row['decided_in'] ?? null, [DecidedIn::Regular->value, DecidedIn::ExtraTime->value], true)) {
                    $validator->errors()->add("$key.decided_in", "Scegli se la vittoria arriva nei 90' o ai supplementari.");
                }
            }
        });
    }

    /** @param  array{home?: ?string, away?: ?string, winner?: ?string, decided_in?: ?string}  $row già validata */
    private function savePrediction(Entry $entry, BracketMatch $m, array $row): void
    {
        if (! isset($row['home'], $row['away'])) {
            if ($m->status === BracketStatus::Done) {
                $m->prediction->delete();
            }

            return;
        }

        $home = (int) $row['home'];
        $away = (int) $row['away'];

        [$winnerId, $decidedIn] = $home === $away
            ? [(int) $row['winner'], DecidedIn::Penalties]
            : [$home > $away ? $m->home->id : $m->away->id, DecidedIn::from($row['decided_in'])];

        $entry->predictions()->updateOrCreate(['match_id' => $m->match->id], [
            'home_goals' => $home,
            'away_goals' => $away,
            'home_team_id' => $m->home->id,
            'away_team_id' => $m->away->id,
            'winner_team_id' => $winnerId,
            'decided_in' => $decidedIn,
        ]);
    }
}
