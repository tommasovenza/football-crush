@extends('layout.app')

@section('page_title', 'Tabellone · '.$entry->name)

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.summary', $entry) }}" class="text-sm font-semibold text-pitch">&larr; Riepilogo gironi</a>
        <header class="mb-6 mt-2">
            <h1 class="break-all text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
            <p class="text-sm text-slate-600">{{ $entry->tournament->name }} {{ $entry->tournament->edition }} · Tabellone</p>
        </header>

        <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="ottavi">
            <h2 id="ottavi" class="bg-navy px-4 py-3 text-lg font-bold text-white">Ottavi <span class="text-gold">di finale</span></h2>
            <ul class="divide-y divide-slate-100">
                @foreach ($roundOf16 as $row)
                    <li class="px-3 py-3 sm:px-4" data-r16="{{ $row['match']->slot }}">
                        <p class="mb-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">
                            <span class="text-pitch">{{ $row['match']->slot }}</span> ·
                            {{ $row['match']->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
                        </p>
                        <div class="flex items-center gap-2">
                            @include('entries.partials.team', ['team' => $row['home'], 'source' => $row['match']->home_source, 'align' => 'left'])
                            <span class="shrink-0 text-xs font-bold text-slate-400">{{ $row['match']->home_source }} · {{ $row['match']->away_source }}</span>
                            @include('entries.partials.team', ['team' => $row['away'], 'source' => $row['match']->away_source, 'align' => 'right'])
                        </div>
                    </li>
                @endforeach
            </ul>
        </section>

        <p class="mt-4 rounded-xl bg-slate-100 p-4 text-sm text-slate-600">
            Gli accoppiamenti nascono dalle tue classifiche dei gironi. La compilazione del tabellone arriverà presto.
        </p>
    </div>
</div>
@endsection
