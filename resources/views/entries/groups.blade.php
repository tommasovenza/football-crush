@extends('layout.app')

@section('page_title', 'Gironi · '.$entry->name)

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.index') }}" class="-my-2 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-pitch">&larr; I miei pronostici</a>
        <header class="mb-6 mt-2">
            <h1 class="wrap-anywhere text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
            <p class="text-base text-slate-600">{{ $entry->tournament->name }} {{ $entry->tournament->edition }} · Fase a gironi</p>
        </header>

        @include('entries.partials.stale-alert', ['count' => $staleCount, 'link' => route('entries.bracket', $entry)])

        <a href="{{ route('entries.summary', $entry) }}"
           class="mb-6 flex items-center justify-between rounded-xl border-2 border-navy bg-white px-4 py-3 font-bold text-navy hover:bg-navy hover:text-white">
            <span>📊 Riepilogo classifiche</span><span>&rarr;</span>
        </a>

        @if ($locked)
            <div class="mb-6 rounded-xl border-l-4 border-navy bg-navy/5 p-4" role="status">
                <p class="font-bold text-navy">🔒 Pronostici chiusi</p>
                <p class="text-base text-slate-600">
                    Si potevano modificare fino al
                    {{ $entry->tournament->predictions_close_at->timezone('Europe/Rome')->locale('it')->translatedFormat('j F Y \a\l\l\e H:i') }}.
                </p>
            </div>
        @elseif (app()->environment('local'))
            <div class="mb-6 rounded-xl border-2 border-dashed border-gold bg-gold/10 p-3">
                <p class="mb-2 text-sm font-bold uppercase tracking-wide text-navy">Solo in locale</p>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <button type="button" data-random-fill
                            class="rounded-lg border-2 border-navy min-h-11 px-4 py-2 font-bold text-navy transition hover:bg-navy hover:text-white">
                        Riempi a caso
                    </button>
                    <button type="button" data-random-fill-save
                            class="rounded-lg bg-navy min-h-11 px-4 py-2 font-bold text-white transition hover:bg-navy-light disabled:opacity-60">
                        Riempi e salva tutto
                    </button>
                </div>
            </div>
        @endif

        @if ($groups->isNotEmpty())
        <div data-group-slider class="mb-8">
            @include('partials.group-slider.buttons')
            <div data-slider-track class="flex snap-x snap-mandatory items-start overflow-x-auto overscroll-x-contain">
            @foreach ($groups as $group)
            <section id="girone-{{ $group->name }}" class="w-full shrink-0 snap-start overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <h2 class="bg-navy px-4 py-3 text-lg font-bold text-white">
                    Girone <span class="text-gold">{{ $group->name }}</span>
                </h2>
                @include('partials.group-slider.arrows', ['index' => $loop->index])

                {{-- Dopo il salvataggio la pagina si riapre qui: l'avviso in cima resterebbe fuori schermo. --}}
                @if ($staleCount > 0 && session('saved_group') === $group->id)
                    <p class="border-b border-slate-100 bg-gold/10 px-4 py-2 text-base text-navy" role="status" data-stale-after-save>
                        ⚠️ {{ $staleCount === 1 ? '1 partita del tabellone' : "$staleCount partite del tabellone" }} da ricontrollare.
                        @if ($entry->type === \App\Enums\EntryType::Lose)
                            Rischi l'esclusione dalla maglia nera.
                        @endif
                        <a href="{{ route('entries.bracket', $entry) }}" class="inline-flex min-h-11 items-center font-bold text-pitch underline">Vai al tabellone</a>
                    </p>
                @endif

                @php($bag = $errors->getBag('group'.$group->id))
                <form method="POST" data-group-form action="{{ route('entries.groups.save', [$entry, $group]) }}">
                @csrf
                <ul class="divide-y divide-slate-100">
                    @foreach ($group->matches as $match)
                        @php($prediction = $predictions->get($match->id))
                        @php($fieldError = $bag->first("predictions.{$match->id}.home") ?: $bag->first("predictions.{$match->id}.away"))
                        <li class="px-3 py-3 sm:px-4">
                            <p class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                                {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
                            </p>
                            <div class="space-y-2">
                                @foreach (['home' => $match->homeTeam, 'away' => $match->awayTeam] as $side => $team)
                                    @php($source = $match->{$side.'_source'})
                                    <label class="flex min-h-12 items-center gap-3">
                                        @include('entries.partials.team')
                                        <input type="number" data-goal-input @disabled($locked) inputmode="numeric" min="0" max="20"
                                               name="predictions[{{ $match->id }}][{{ $side }}]"
                                               value="{{ old("predictions.{$match->id}.$side", $prediction?->{$side.'_goals'}) }}"
                                               aria-label="Gol {{ $team?->name ?? $source }}"
                                               class="h-12 w-14 shrink-0 rounded-lg border-2 {{ $fieldError ? 'border-red-500' : 'border-slate-300' }} text-center text-lg font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40 disabled:border-slate-200 disabled:bg-slate-50 disabled:text-slate-700">
                                    </label>
                                @endforeach
                            </div>
                            @if ($fieldError)
                                <p class="mt-2 text-base font-semibold text-red-600">{{ $fieldError }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>

                <div class="flex flex-col gap-2 border-t border-slate-100 bg-slate-50 px-4 py-3 sm:flex-row sm:items-center sm:justify-between">
                    @if ($locked)
                        <p class="text-base text-slate-500">Girone {{ $group->name }} · pronostici chiusi</p>
                    @elseif ($bag->has('locked'))
                        <p class="text-base font-semibold text-red-600" role="alert">{{ $bag->first('locked') }}</p>
                    @elseif (session('saved_group') === $group->id)
                        <p class="text-base font-semibold text-pitch" role="status">✓ Girone {{ $group->name }} salvato</p>
                    @elseif ($bag->any())
                        <p class="text-base font-semibold text-red-600" role="alert">Controlla i campi in rosso.</p>
                    @else
                        <span></span>
                    @endif
                    @unless ($locked)
                    <button type="submit"
                            class="w-full rounded-lg bg-gold px-4 py-3 font-bold text-navy shadow-sm transition hover:brightness-95 sm:w-auto">
                        Salva girone {{ $group->name }}
                    </button>
                    @endunless
                </div>
                </form>

                @include('entries.partials.standings', ['rows' => $standings[$group->id], 'tournament' => $entry->tournament])
            </section>
            @endforeach
            </div>
        </div>
        @else
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">I gironi di questo torneo non sono ancora pronti.</p>
            </div>
        @endif
    </div>
</div>
@endsection
