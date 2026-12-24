@extends('layout.app')

@use('App\Enums\QualifiersStatus')
@section('page_title', 'Squadre degli ottavi · Admin')

@section('content')
@php
    $status = $qualifiers->status;
    $isConfirmed = in_array($status, [QualifiersStatus::Confirmed, QualifiersStatus::Changed], true);
    $missing = $qualifiers->standings->missingCount();
    $sourceLabel = fn (string $s) => strlen($s) > 2
        ? 'Terza da '.implode(', ', str_split(substr($s, 1)))
        : ($s[0] === '1' ? 'Prima' : 'Seconda').' girone '.$s[1];
@endphp
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('admin.index') }}" class="-my-2 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-pitch">&larr; Admin</a>
        <header class="mb-6 mt-2">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">Squadre degli ottavi</h1>
            <p class="text-base text-slate-600">{{ $tournament->name }} {{ $tournament->edition }}</p>
        </header>

        @error('outdated')
            <p class="mb-6 rounded-xl border-l-4 border-red-500 bg-white p-4 text-base font-semibold text-red-600" role="alert">{{ $message }}</p>
        @enderror
        @if ($errors->has('teams*'))
            <p class="mb-6 rounded-xl border-l-4 border-red-500 bg-white p-4 text-base font-semibold text-red-600" role="alert">Non è stato salvato niente: controlla le squadre in rosso.</p>
        @elseif (session('confirmed'))
            <p class="mb-6 rounded-xl border-l-4 border-pitch bg-pitch/10 p-4 text-base font-semibold text-pitch" role="status">✓ Ottavi confermati</p>
        @endif

        @if ($status === QualifiersStatus::Changed)
            <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="alert">
                <p class="font-bold text-navy">⚠️ I gironi sono cambiati dopo la conferma</p>
                <p class="text-base text-slate-700">
                    @if ($missing)
                        Ora manca qualche risultato: qui sotto ci sono le squadre che avevi confermato.
                    @else
                        Qui sotto ci sono le squadre che avevi confermato. Dove il calcolo ora dice altro, lo trovi scritto. Scegli e conferma di nuovo.
                    @endif
                </p>
            </div>
        @endif

        @if ($missing)
            <div class="mb-6 rounded-xl border-l-4 border-navy bg-navy/5 p-4" role="status">
                <p class="font-bold text-navy">{{ $missing === 1 ? 'Manca 1 risultato' : "Mancano $missing risultati" }} dei gironi</p>
                <p class="text-base text-slate-600">Gli ottavi si confermano a gironi finiti. <a href="{{ route('admin.matches.index') }}" class="font-semibold text-pitch underline">Vai alle partite</a></p>
            </div>
        @endif

        @if ($doubts)
            <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="alert" data-doubts>
                <p class="font-bold text-navy">⚠️ Squadre pari in tutto</p>
                <ul class="mt-1 text-base text-slate-700">
                    @foreach ($doubts as $doubt)
                        <li><strong>{{ $doubt['where'] }}:</strong> {{ collect($doubt['teams'])->pluck('name')->join(', ', ' e ') }}</li>
                    @endforeach
                </ul>
                <p class="mt-1 text-base text-slate-700">Qui l'ordine viene da ranking FIFA e alfabeto: confrontalo con la classifica ufficiale.</p>
            </div>
        @endif

        @if ($isConfirmed || $qualifiers->computed)
            <form method="POST" action="{{ route('admin.qualifiers.update') }}">
                @csrf
                @method('PUT')
                <input type="hidden" name="fingerprint" value="{{ $qualifiers->fingerprint() }}">
                <ul class="divide-y divide-slate-200 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    @foreach ($qualifiers->matches as $match)
                        <li class="space-y-3 px-3 py-4 sm:px-4" data-slot="{{ $match->slot }}">
                            <p class="text-sm font-semibold uppercase tracking-wide text-slate-500">
                                <span class="text-pitch">{{ $match->slot }}</span> ·
                                {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
                            </p>
                            @foreach (['home', 'away'] as $side)
                                @php
                                    $source = $match->{$side.'_source'};
                                    $computed = $qualifiers->computed[$source] ?? null;
                                    $current = $isConfirmed ? $match->{$side.'_team_id'} : $computed?->id;
                                    $selected = (int) old("teams.$source", $current);
                                    $differs = $isConfirmed && $computed && $computed->id !== $match->{$side.'_team_id'};
                                @endphp
                                <div>
                                    <label class="block text-base font-semibold text-slate-600">
                                        {{ $sourceLabel($source) }}
                                        <select name="teams[{{ $source }}]" @disabled(! $qualifiers->computed)
                                                class="mt-1 block h-12 w-full rounded-lg border-2 {{ $errors->has("teams.$source") ? 'border-red-500' : ($differs ? 'border-gold' : 'border-slate-300') }} bg-white px-3 text-base font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40 disabled:bg-slate-50">
                                            <option value="">Scegli una squadra</option>
                                            @foreach ($qualifiers->candidates($source) as $team)
                                                <option value="{{ $team->id }}" @selected($selected === $team->id)>{{ $team->name }}</option>
                                            @endforeach
                                        </select>
                                    </label>
                                    @if ($differs)
                                        <p class="mt-1 text-base text-slate-700" data-differs>Dal calcolo dei gironi: <strong>{{ $computed->name }}</strong></p>
                                    @endif
                                    @error("teams.$source")
                                        <p class="mt-1 text-base font-semibold text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endforeach
                        </li>
                    @endforeach
                </ul>
                @if ($qualifiers->computed)
                    <button type="submit" class="mt-4 w-full rounded-lg bg-gold px-4 py-3 font-bold text-navy shadow-sm transition hover:brightness-95">
                        {{ $isConfirmed ? 'Conferma di nuovo' : 'Conferma gli ottavi' }}
                    </button>
                    <p class="mt-2 text-center text-base text-slate-600">Con la conferma le squadre entrano nel tabellone e danno i punti di arrivo.</p>
                @endif
            </form>
        @endif
    </div>
</div>
@endsection
