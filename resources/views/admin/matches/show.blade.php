@extends('layout.app')

@section('page_title', $match->homeTeam->name.'–'.$match->awayTeam->name.' · Admin')

@section('content')
@php
    $knockout = $match->stage->isKnockout();
    $title = $knockout ? $match->stage->label() : 'Girone '.$match->group->name;
    $goals = ['home' => old('home', $match->home_goals), 'away' => old('away', $match->away_goals)];
    $filled = is_numeric($goals['home']) && is_numeric($goals['away']);
    $draw = $filled && (int) $goals['home'] === (int) $goals['away'];
    $through = $match->stage->isFinal() ? 'Vince' : 'Passa';
    $blocked = $errors->first('blocked') ?: $errors->first('outdated');
@endphp
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('admin.matches.index') }}#{{ $match->adminTab() }}" class="-my-2 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-pitch">&larr; {{ $title }}</a>
        <header class="mb-6 mt-2">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">{{ $match->isPlayed() ? 'Correggi il risultato' : 'Inserisci il risultato' }}</h1>
            <p class="text-base text-slate-600">
                {{ $title }} · {{ $match->slot }} ·
                {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M Y · H:i') ?? 'Data da definire' }}
            </p>
        </header>

        @if ($blocked)
            <p class="mb-6 rounded-xl border-l-4 border-red-500 bg-white p-4 text-base font-semibold text-red-600" role="alert">{{ $blocked }}</p>
        @endif

        @if ($match->kickoff_at?->isFuture())
            <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="status">
                <p class="font-bold text-navy">⚠️ Questa partita non è ancora iniziata</p>
                <p class="text-base text-slate-700">Controlla di aver aperto quella giusta.</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.matches.update', $match) }}" novalidate
              class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" @if ($knockout) data-bracket-match @endif>
            @csrf
            @method('PUT')
            <div class="p-4">
                @if ($knockout)
                    <p class="mb-3 text-base text-slate-600">Gol al 120', rigori esclusi.</p>
                @endif
                <div class="space-y-3">
                    @foreach (['home' => $match->homeTeam, 'away' => $match->awayTeam] as $side => $team)
                        <div class="group rounded-lg data-through:bg-pitch/10" data-side-row="{{ $side }}" @if ($match->winner_team_id === $team->id) data-through @endif>
                            @if ($knockout)
                                <input type="hidden" name="{{ $side }}_team" value="{{ $team->id }}">
                            @endif
                            <label class="flex items-center gap-3 {{ $knockout ? 'px-2 py-1' : '' }}">
                                <span class="fi fi-{{ $team->flag_code }} shrink-0 rounded-sm shadow-sm" style="font-size: 1.4rem"></span>
                                <span class="min-w-0 flex-1 font-semibold leading-tight text-navy">
                                    {{ $team->name }}
                                    <span class="hidden text-sm font-bold text-pitch group-data-through:block">✓ {{ $through }}</span>
                                </span>
                                <input type="number" name="{{ $side }}" data-goals="{{ $side }}" inputmode="numeric" min="0" max="20"
                                       value="{{ $goals[$side] }}" aria-label="Gol {{ $team->name }}"
                                       class="h-14 w-16 shrink-0 rounded-lg border-2 {{ $errors->has($side) ? 'border-red-500' : 'border-slate-300' }} bg-white text-center text-2xl font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                            </label>
                            @error($side)
                                <p class="mt-1 text-right text-base font-semibold text-red-600" role="alert">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>
                @if ($knockout)
                    @include('partials.knockout-choices', [
                        'home' => $match->homeTeam, 'away' => $match->awayTeam,
                        'winnerField' => 'winner', 'decidedInField' => 'decided_in',
                        'winner' => (int) old('winner', $match->winner_team_id),
                        'decidedIn' => old('decided_in', $match->decided_in?->value),
                        'disabled' => false,
                        'question' => 'Pareggio: chi '.mb_strtolower($through).' ai rigori?',
                    ])
                    @foreach (['winner', 'decided_in'] as $field)
                        @error($field)
                            <p class="mt-2 text-base font-semibold text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    @endforeach
                @endif
            </div>
            <div class="border-t border-slate-100 bg-slate-50 px-4 py-3">
                <button type="submit" class="w-full rounded-lg bg-gold px-4 py-3 font-bold text-navy shadow-sm transition hover:brightness-95">
                    Salva il risultato
                </button>
            </div>
        </form>

        @if ($match->isPlayed())
            <form method="POST" action="{{ route('admin.matches.destroy', $match) }}" class="mt-6 text-center"
                  onsubmit="return confirm('Togliere il risultato? La partita torna da giocare.')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-3 text-base font-bold text-red-600 underline">Togli il risultato</button>
            </form>
        @endif
    </div>
</div>
@endsection
