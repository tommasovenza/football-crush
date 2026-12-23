@extends('layout.app')

@section('page_title', 'Riepilogo · '.$entry->name)

@section('content')
@php($tournament = $entry->tournament)
@php($missing = $data->missingCount())
@php($complete = $data->isComplete())
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.groups', $entry) }}" class="text-sm font-semibold text-pitch">&larr; Torna ai gironi</a>
        <header class="mb-6 mt-2">
            <h1 class="break-all text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
            <p class="text-sm text-slate-600">{{ $tournament->name }} {{ $tournament->edition }} · Riepilogo dei gironi</p>
        </header>

        @include('entries.partials.stale-alert', ['count' => $staleCount, 'link' => route('entries.bracket', $entry)])

        @if ($missing > 0)
            <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="alert">
                <p class="font-bold text-navy">
                    {{ $missing === 1 ? 'Manca 1 partita' : "Mancano $missing partite" }}
                </p>
                <p class="text-sm text-slate-600">Le classifiche sono provvisorie: completa i gironi per costruire il tabellone.</p>
                <a href="{{ route('entries.groups', $entry) }}" class="mt-2 inline-block text-sm font-bold text-pitch underline">Completa i pronostici</a>
            </div>
        @elseif ($complete)
            <div class="mb-6 rounded-xl border-l-4 border-pitch bg-pitch/10 p-4" role="status">
                <p class="font-bold text-pitch">✓ Gironi completi</p>
            </div>
        @endif

        <div class="grid gap-6">
            @forelse ($data->groups as $group)
                <section id="girone-{{ $group->name }}" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="bg-navy px-4 py-2 font-bold text-white">Girone <span class="text-gold">{{ $group->name }}</span></h2>
                    @if ($data->standings[$group->id])
                        @include('entries.partials.standings', [
                            'rows' => $data->standings[$group->id],
                            'tournament' => $tournament,
                            'title' => 'Classifica',
                            'thirdQualifies' => $tournament->best_thirds > 0 ? in_array($group->name, $qualifiedThirds, true) : null,
                        ])
                    @else
                        <p class="px-4 py-3 text-sm text-slate-500">Squadre non ancora sorteggiate.</p>
                    @endif
                </section>
            @empty
                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                    <p class="text-lg font-bold text-navy">I gironi di questo torneo non sono ancora pronti.</p>
                </div>
            @endforelse
        </div>

        @if ($thirds)
            <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="terze">
                <h2 id="terze" class="bg-pitch px-4 py-2 font-bold text-white">Migliori terze · ne passano {{ $tournament->best_thirds }}</h2>
                <ol class="divide-y divide-slate-100">
                    @foreach ($thirds as $i => $row)
                        @php($in = $i < $tournament->best_thirds && $row['played'] > 0)
                        <li class="flex items-center gap-2 px-4 py-2 text-sm {{ $in ? 'bg-pitch/5' : 'text-slate-500' }}" @if ($in) data-qualified-third @endif>
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-xs font-bold {{ $in ? 'bg-pitch text-white' : '' }}">{{ $i + 1 }}</span>
                            <span class="fi fi-{{ $row['team']->flag_code }} rounded-sm shadow-sm"></span>
                            <span class="flex-1 truncate font-semibold {{ $in ? 'text-navy' : '' }}">{{ $row['team']->name }} <span class="font-normal text-slate-500">({{ $row['group'] }})</span></span>
                            <span class="w-10 text-center">{{ $row['goal_difference'] > 0 ? '+' : '' }}{{ $row['goal_difference'] }}</span>
                            <span class="w-8 text-center font-bold text-navy">{{ $row['points'] }}</span>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        <div class="sticky bottom-0 mt-6 bg-gradient-to-t from-white via-white pb-4 pt-6">
            @if ($complete)
                <a href="{{ route('entries.bracket', $entry) }}" data-bracket-button
                   class="block w-full rounded-xl bg-gold px-4 py-4 text-center text-lg font-bold text-navy shadow-md">Vai al tabellone &rarr;</a>
            @else
                <span aria-disabled="true" data-bracket-button
                      class="block w-full cursor-not-allowed rounded-xl bg-slate-200 px-4 py-4 text-center text-lg font-bold text-slate-500">Vai al tabellone</span>
                <p class="mt-2 text-center text-xs text-slate-500">Si attiva quando tutte le partite dei gironi hanno un pronostico.</p>
            @endif
        </div>
    </div>
</div>
@endsection
