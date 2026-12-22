@extends('layout.app')

@section('page_title', 'Gironi · '.$entry->name)

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.index') }}" class="text-sm font-semibold text-pitch">&larr; I miei pronostici</a>
        <header class="mb-6 mt-2">
            <h1 class="break-all text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
            <p class="text-sm text-slate-600">{{ $entry->tournament->name }} {{ $entry->tournament->edition }} · Fase a gironi</p>
        </header>

        @forelse ($groups as $group)
            <section id="girone-{{ $group->name }}" class="mb-8 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <h2 class="bg-navy px-4 py-3 text-lg font-bold text-white">
                    Girone <span class="text-gold">{{ $group->name }}</span>
                </h2>

                <ul class="divide-y divide-slate-100">
                    @foreach ($group->matches as $match)
                        @php($prediction = $predictions->get($match->id))
                        <li class="px-3 py-3 sm:px-4">
                            <p class="mb-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">
                                {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
                            </p>
                            <div class="flex items-center gap-2">
                                @include('entries.partials.team', ['team' => $match->homeTeam, 'source' => $match->home_source, 'align' => 'left'])

                                <div class="flex shrink-0 items-center gap-1">
                                    <input type="number" inputmode="numeric" min="0" max="20"
                                           name="predictions[{{ $match->id }}][home]"
                                           value="{{ $prediction?->home_goals }}"
                                           aria-label="Gol {{ $match->homeTeam?->name ?? $match->home_source }}"
                                           class="h-11 w-12 rounded-lg border-2 border-slate-300 text-center text-lg font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                                    <span class="font-bold text-slate-400">–</span>
                                    <input type="number" inputmode="numeric" min="0" max="20"
                                           name="predictions[{{ $match->id }}][away]"
                                           value="{{ $prediction?->away_goals }}"
                                           aria-label="Gol {{ $match->awayTeam?->name ?? $match->away_source }}"
                                           class="h-11 w-12 rounded-lg border-2 border-slate-300 text-center text-lg font-bold text-navy focus:border-gold focus:outline-none focus:ring-2 focus:ring-gold/40">
                                </div>

                                @include('entries.partials.team', ['team' => $match->awayTeam, 'source' => $match->away_source, 'align' => 'right'])
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">I gironi di questo torneo non sono ancora pronti.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
