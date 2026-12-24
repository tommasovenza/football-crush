@extends('layout.app')

@section('page_title', 'Classifica · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        @if (! $tournament)
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">Nessun torneo in programma.</p>
            </div>
        @else
            <header class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-pitch">{{ $tournament->name }} {{ $tournament->edition }}</p>
                <h1 class="text-3xl font-bold text-navy sm:text-4xl">Classifica</h1>
                <p class="mt-1 text-base text-slate-600">Ci sono solo i pronostici completi. <a href="{{ route('rules') }}" class="inline-flex min-h-11 items-center font-semibold text-pitch underline">Il regolamento</a></p>
            </header>

            @if ($isOpen)
                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center" data-leaderboard-closed>
                    <p class="text-lg font-bold text-navy">La classifica parte con il torneo.</p>
                    <p class="mt-1 text-base text-slate-600">
                        @if ($tournament->predictions_close_at)
                            I pronostici si chiudono il {{ $tournament->predictions_close_at->timezone('Europe/Rome')->format('d/m/Y \a\l\l\e H:i') }}, ora italiana.
                        @else
                            I pronostici si chiudono al fischio d'inizio della prima partita.
                        @endif
                    </p>
                </div>
            @else
                @if (! $hasResults)
                    <p class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4 text-base text-navy" role="status">Non c'è ancora nessun risultato: per ora sono tutti a zero punti.</p>
                @endif

                <nav class="mb-6 grid grid-cols-2 gap-3 text-center font-bold" aria-label="Classifiche">
                    <a href="#principale" class="rounded-lg bg-pitch px-3 py-3 text-white">Principale</a>
                    <a href="#maglia-nera" class="rounded-lg bg-navy px-3 py-3 text-white">Maglia nera</a>
                </nav>

                @include('public.partials.leaderboard-table', [
                    'id' => 'principale', 'title' => 'Classifica principale', 'color' => 'bg-pitch',
                    'hint' => 'Vince chi fa più punti. A pari punti, chi ha più risultati esatti.',
                    'rows' => $leaderboard->win, 'tiebreak' => 'Esatti', 'count' => 'exactCount',
                ])
                @include('public.partials.leaderboard-table', [
                    'id' => 'maglia-nera', 'title' => 'Maglia nera', 'color' => 'bg-navy',
                    'hint' => 'Vince chi fa meno punti. A pari punti, chi ha indovinato meno esiti (1 X 2).',
                    'rows' => $leaderboard->lose, 'tiebreak' => 'Esiti', 'count' => 'outcomesCount',
                ])
            @endif
        @endif
    </div>
</div>
@endsection
