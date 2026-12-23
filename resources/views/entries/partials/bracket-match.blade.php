{{-- Una partita del tabellone. Squadre una sopra l'altra: da telefono i nomi si leggono interi. --}}
@use('App\Enums\BracketStatus')
@use('App\Enums\DecidedIn')
@php
    $match = $m->match;
    $id = $match->id;
    $waiting = $m->status === BracketStatus::Waiting;
    $stale = $m->status === BracketStatus::Stale;
    // Un pronostico fatto per altre squadre non riempie i campi: si mostra come promemoria.
    $saved = $m->status === BracketStatus::Done ? $m->prediction : null;
    $goals = [
        'home' => old("predictions.$id.home", $saved?->home_goals),
        'away' => old("predictions.$id.away", $saved?->away_goals),
    ];
    $winner = (int) old("predictions.$id.winner", $saved?->winner_team_id);
    $decidedIn = old("predictions.$id.decided_in", $saved?->decided_in?->value);
    $filled = is_numeric($goals['home']) && is_numeric($goals['away']);
    $draw = $filled && (int) $goals['home'] === (int) $goals['away'];
    $error = collect(['home', 'away', 'winner', 'decided_in'])->map(fn ($f) => $bag->first("predictions.$id.$f"))->first(fn ($e) => $e !== '');
    $sourceLabel = fn (?string $s) => preg_match('/^([WL]):(.+)$/', $s ?? '', $x) ? ($x[1] === 'W' ? 'Vincente ' : 'Perdente ').$x[2] : $s;
    $choice = 'flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-lg border-2 border-slate-300 bg-white px-2 py-2 text-center text-sm font-bold text-navy has-checked:border-navy has-checked:bg-navy has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-gold has-disabled:cursor-default';
@endphp
<li class="px-3 py-4 sm:px-4 {{ $stale ? 'bg-gold/10' : '' }}" data-slot="{{ $match->slot }}" data-status="{{ $m->status->value }}"
    @unless ($waiting) data-bracket-match @endunless @if ($error) data-match-error @endif>
    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-slate-500">
        <span class="text-pitch">{{ $match->stage === App\Enums\Stage::ThirdPlace || $match->stage === App\Enums\Stage::Final ? $match->stage->label() : $match->slot }}</span> ·
        {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
    </p>

    @if ($stale)
        @php($old = $m->prediction)
        <div class="mb-3 text-sm text-slate-700">
            <p class="font-bold text-navy">⚠️ Da ricontrollare: le squadre sono cambiate</p>
            <p>Prima: {{ $old->homeTeam?->name }}–{{ $old->awayTeam?->name }} {{ $old->home_goals }}-{{ $old->away_goals }}@if ($old->winner), passava {{ $old->winner->name }}@endif</p>
            @if ($locked)
                <p>Vale come non compilata: zero punti.</p>
            @endif
        </div>
    @endif

    <div class="space-y-2">
        @foreach (['home' => $m->home, 'away' => $m->away] as $side => $team)
            @php($source = $sourceLabel($match->{$side.'_source'}))
            <div class="group flex min-h-12 items-center gap-3 rounded-lg px-2 data-through:bg-pitch/10" data-side-row="{{ $side }}"
                 @if ($saved && $m->winner()->is($team)) data-through @endif>
                @if ($team)
                    <span class="fi fi-{{ $team->flag_code }} shrink-0 rounded-sm shadow-sm" style="font-size: 1.4rem"></span>
                    <span class="min-w-0 flex-1 font-semibold leading-tight text-navy">
                        {{ $team->name }}
                        <span class="hidden text-xs font-bold text-pitch group-data-through:block">✓ Passa</span>
                    </span>
                @else
                    <span class="inline-block h-[1.05rem] w-[1.4rem] shrink-0 rounded-sm bg-slate-200"></span>
                    <span class="min-w-0 flex-1 font-semibold text-slate-500">{{ $source }}</span>
                @endif
                @unless ($waiting)
                    <input type="hidden" name="predictions[{{ $id }}][{{ $side }}_team]" value="{{ $team->id }}">
                    <input type="number" data-goals="{{ $side }}" @disabled($locked) inputmode="numeric" min="0" max="20"
                           name="predictions[{{ $id }}][{{ $side }}]" value="{{ $goals[$side] }}"
                           aria-label="Gol {{ $team->name }}"
                           class="h-12 w-14 shrink-0 rounded-lg border-2 {{ $error ? 'border-red-500' : 'border-slate-300' }} bg-white text-center text-lg font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40 disabled:border-slate-200 disabled:bg-slate-50 disabled:text-slate-700">
                @endunless
            </div>
        @endforeach
    </div>

    @if ($waiting)
        @if ($m->prediction)
            <p class="mt-2 text-sm text-slate-600">Il tuo pronostico è salvato: torna valido se qui arrivano le stesse squadre.</p>
        @endif
    @else
        <fieldset class="mt-3" data-choice="winner" @if (! $draw) hidden @endif>
            <legend class="mb-2 text-sm font-semibold text-slate-600">Pareggio: chi passa ai rigori?</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach (['home' => $m->home, 'away' => $m->away] as $side => $team)
                    <label class="{{ $choice }}">
                        <input type="radio" class="sr-only" data-side="{{ $side }}" name="predictions[{{ $id }}][winner]" value="{{ $team->id }}" @checked($winner === $team->id) @disabled($locked)>
                        {{ $team->name }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <fieldset class="mt-3" data-choice="decided_in" @if (! $filled || $draw) hidden @endif>
            <legend class="mb-2 text-sm font-semibold text-slate-600">Quando arriva la vittoria?</legend>
            <div class="grid grid-cols-2 gap-2">
                @foreach ([[DecidedIn::Regular, "Nei 90'"], [DecidedIn::ExtraTime, 'Ai supplementari']] as [$case, $label])
                    <label class="{{ $choice }}">
                        <input type="radio" class="sr-only" name="predictions[{{ $id }}][decided_in]" value="{{ $case->value }}" @checked($decidedIn === $case->value) @disabled($locked)>
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>
    @endif

    @if ($error)
        <p class="mt-2 text-sm font-semibold text-red-600">{{ $error }}</p>
    @endif
</li>
