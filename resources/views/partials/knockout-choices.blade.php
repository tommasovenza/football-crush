{{-- Scelte sotto il risultato di una partita a eliminazione diretta; quale si vede lo decide bracket-match.js.
     $home, $away: squadre; $winnerField, $decidedInField: nomi dei campi; $winner, $decidedIn: valori scelti;
     $filled, $draw: stato dei gol; $disabled; $question: domanda dei rigori. --}}
@use('App\Enums\DecidedIn')
{{-- relative: senza, gli input sr-only escono dallo slider e allargano la pagina. --}}
@php($choice = 'relative flex min-h-12 cursor-pointer items-center justify-center gap-2 rounded-lg border-2 border-slate-300 bg-white px-2 py-2 text-center text-base leading-tight font-bold text-navy has-checked:border-navy has-checked:bg-navy has-checked:text-white has-focus-visible:ring-2 has-focus-visible:ring-gold has-disabled:cursor-default')
<fieldset class="mt-3" data-choice="winner" @if (! $draw) hidden @endif>
    <legend class="mb-2 text-base font-semibold text-slate-600">{{ $question ?? 'Pareggio: chi passa ai rigori?' }}</legend>
    <div class="grid grid-cols-2 gap-2">
        @foreach (['home' => $home, 'away' => $away] as $side => $team)
            <label class="{{ $choice }}">
                <input type="radio" class="sr-only" data-side="{{ $side }}" name="{{ $winnerField }}" value="{{ $team->id }}" @checked($winner === $team->id) @disabled($disabled)>
                {{ $team->name }}
            </label>
        @endforeach
    </div>
</fieldset>
<fieldset class="mt-3" data-choice="decided_in" @if (! $filled || $draw) hidden @endif>
    <legend class="mb-2 text-base font-semibold text-slate-600">Quando arriva la vittoria?</legend>
    <div class="grid grid-cols-2 gap-2">
        @foreach ([[DecidedIn::Regular, "Nei 90'"], [DecidedIn::ExtraTime, 'Ai supplementari']] as [$case, $label])
            <label class="{{ $choice }}">
                <input type="radio" class="sr-only" name="{{ $decidedInField }}" value="{{ $case->value }}" @checked($decidedIn === $case->value) @disabled($disabled)>
                {{ $label }}
            </label>
        @endforeach
    </div>
</fieldset>
