@extends('layout.app')

@use('App\Enums\BracketStatus')
@section('page_title', 'Tabellone · '.$entry->name)

@section('content')
@php
    // "Finali" solo se c'è anche la finale 3° posto.
    $names = $rounds->map(fn ($r) => $r['round'] === App\Enums\BracketRound::Finals && $r['matches']->count() === 1 ? 'Finale' : $r['round']->label());
    $champion = $bracket->match('F')?->winner();
    $complete = $bracket->matches()->every(fn ($m) => $m->status === BracketStatus::Done);
@endphp
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.summary', $entry) }}" class="-my-2 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-pitch">&larr; Riepilogo gironi</a>
        <header class="mb-6 mt-2">
            <h1 class="wrap-anywhere text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
            <p class="text-base text-slate-600">{{ $entry->tournament->name }} {{ $entry->tournament->edition }} · Tabellone</p>
        </header>

        @if ($locked)
            <div class="mb-6 rounded-xl border-l-4 border-navy bg-navy/5 p-4" role="status">
                <p class="font-bold text-navy">🔒 Pronostici chiusi</p>
                <p class="text-base text-slate-600">
                    Si potevano modificare fino al
                    {{ $entry->tournament->predictions_close_at->timezone('Europe/Rome')->locale('it')->translatedFormat('j F Y \a\l\l\e H:i') }}.
                </p>
            </div>
        @endif

        @include('entries.partials.stale-alert', ['count' => $bracket->staleCount()])

        @if ($complete)
            <div class="mb-6 rounded-xl border-l-4 border-pitch bg-pitch/10 p-4" role="status">
                <p class="font-bold text-pitch">✓ Tabellone completo</p>
                <p class="text-base text-slate-700">Per te vince: <strong>{{ $champion?->name }}</strong></p>
            </div>
        @endif

        <div data-group-slider class="mb-8">
            <nav class="mb-4 grid grid-cols-4 gap-2" aria-label="Turni">
                @foreach ($rounds as $i => ['round' => $round, 'matches' => $matches])
                    @php($done = $matches->filter(fn ($m) => $m->status === BracketStatus::Done)->count())
                    @php($roundStale = $matches->contains(fn ($m) => $m->status === BracketStatus::Stale))
                    <a href="#{{ $round->value }}" data-slide-to="{{ $i }}"
                       aria-label="{{ $names[$i] }}, {{ $done }} di {{ $matches->count() }} compilate{{ $roundStale ? ', da ricontrollare' : '' }}"
                       class="flex h-14 flex-col items-center justify-center rounded-lg bg-pitch text-base font-bold text-white shadow-sm transition hover:brightness-110 aria-[current=true]:bg-navy aria-[current=true]:text-gold aria-[current=true]:ring-2 aria-[current=true]:ring-gold">
                        <span>{{ $names[$i] === 'Semifinali' ? 'Semi' : $names[$i] }}</span>
                        <span class="text-sm font-semibold">{{ $roundStale ? '⚠️ ' : '' }}{{ $done }}/{{ $matches->count() }}</span>
                    </a>
                @endforeach
            </nav>

            <div data-slider-track class="flex snap-x snap-mandatory items-start overflow-x-auto overscroll-x-contain">
            @foreach ($rounds as $i => ['round' => $round, 'matches' => $matches])
                @php($bag = $errors->getBag('round_'.$round->value))
                @php($open = $matches->contains(fn ($m) => $m->status !== BracketStatus::Waiting))
                <section id="{{ $round->value }}" class="w-full shrink-0 snap-start scroll-mt-20 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="bg-navy px-4 py-3 text-lg font-bold text-white">{{ $names[$i] }}</h2>
                    <div class="flex items-center justify-between bg-slate-50 px-4 text-base font-semibold">
                        @if ($i > 0)
                            <a href="#{{ $rounds[$i - 1]['round']->value }}" data-slide-to="{{ $i - 1 }}" class="py-3 text-pitch hover:underline">&lsaquo; {{ $names[$i - 1] }}</a>
                        @else
                            <span></span>
                        @endif
                        @if ($i < $rounds->count() - 1)
                            <a href="#{{ $rounds[$i + 1]['round']->value }}" data-slide-to="{{ $i + 1 }}" class="py-3 text-pitch hover:underline">{{ $names[$i + 1] }} &rsaquo;</a>
                        @endif
                    </div>

                    {{-- Messaggi in cima: dopo il salvataggio la pagina si riapre qui. --}}
                    @if ($bag->has('locked') || $bag->has('outdated'))
                        <p class="border-b border-slate-100 px-4 py-3 text-base font-semibold text-red-600" role="alert">{{ $bag->first('locked') ?: $bag->first('outdated') }}</p>
                    @elseif ($bag->any())
                        <p class="border-b border-slate-100 px-4 py-3 text-base font-semibold text-red-600" role="alert">Non è stato salvato niente: controlla le partite in rosso.</p>
                    @elseif (session('saved_round') === $round->value)
                        <p class="border-b border-slate-100 bg-pitch/10 px-4 py-3 text-base font-semibold text-pitch" role="status">✓ {{ $names[$i] }}: salvato</p>
                    @endif

                    @if (! $locked && $i > 0 && $matches->contains(fn ($m) => $m->status === BracketStatus::Waiting))
                        <p class="border-b border-slate-100 px-4 py-3 text-base text-slate-600">Le squadre che mancano arrivano dal turno prima: completa e salva {{ ['ottavi' => 'gli ottavi', 'quarti' => 'i quarti', 'semifinali' => 'le semifinali'][$rounds[$i - 1]['round']->value] }}.</p>
                    @endif

                    <form method="POST" action="{{ route('entries.bracket.save', [$entry, $round]) }}" novalidate>
                        @csrf
                        <ul class="divide-y divide-slate-200">
                            @foreach ($matches as $m)
                                @include('entries.partials.bracket-match')
                            @endforeach
                        </ul>
                        @if ($open && ! $locked)
                            <div class="border-t border-slate-100 bg-slate-50 px-4 py-3">
                                <button type="submit" class="w-full rounded-lg bg-gold px-4 py-3 font-bold text-navy shadow-sm transition hover:brightness-95">
                                    Salva {{ $names[$i] }}
                                </button>
                            </div>
                        @endif
                    </form>
                </section>
            @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
