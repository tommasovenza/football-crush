@extends('layout.app')

@section('page_title', 'I miei pronostici')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <header class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-navy sm:text-3xl">I miei pronostici</h1>
            </div>
            @if ($canCreate)
                <a href="{{ route('entries.create') }}"
                   class="w-full rounded-lg bg-gold px-4 py-3 text-center font-bold text-navy shadow-sm transition hover:brightness-95 sm:w-auto">
                    + Crea pronostico
                </a>
            @endif
        </header>

        @forelse ($entriesByTournament as $entries)
            @php($tournament = $entries->first()->tournament)
            <section class="mb-8">
                <div class="mb-3 flex items-baseline justify-between gap-2 border-b-2 border-navy pb-2">
                    <h2 class="text-lg font-bold text-navy">{{ $tournament->name }} {{ $tournament->edition }}</h2>
                    <span class="shrink-0 text-base text-slate-500">{{ $entries->count() }}/{{ $max }} pronostici</span>
                </div>

                <ul class="space-y-3">
                    @foreach ($entries as $entry)
                        @php($isWin = $entry->type === \App\Enums\EntryType::Win)
                        @php($total = $tournament->matches_count)
                        @php($percent = $total ? round($entry->predictions_count / $total * 100) : 0)
                        <li>
                            <a href="{{ route('entries.groups', $entry) }}"
                               class="flex overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-gold hover:shadow-md focus:outline-none focus:ring-2 focus:ring-gold">
                                <div class="w-2 shrink-0 {{ $isWin ? 'bg-pitch' : 'bg-navy' }}"></div>
                                <div class="flex-1 p-4">
                                    <div class="flex flex-col-reverse items-start gap-2 sm:flex-row sm:justify-between sm:gap-3">
                                        <h3 class="wrap-anywhere text-lg font-bold text-navy">{{ $entry->name }}</h3>
                                        <span class="shrink-0 rounded-full px-3 py-1 text-sm font-bold uppercase
                                            {{ $isWin ? 'bg-pitch/10 text-pitch' : 'bg-navy text-white' }}">
                                            {{ $isWin ? 'Per vincere' : 'Per perdere' }}
                                        </span>
                                    </div>

                                    <div class="mt-3">
                                        <div class="flex justify-between text-base text-slate-600">
                                            <span>Partite compilate</span>
                                            <span class="font-semibold">{{ $entry->predictions_count }}/{{ $total }}</span>
                                        </div>
                                        <div class="mt-1 h-2 overflow-hidden rounded-full bg-slate-100">
                                            <div class="h-full rounded-full bg-gold" style="width: {{ $percent }}%"></div>
                                        </div>
                                    </div>

                                    <dl class="mt-3 flex gap-6 text-base">
                                        <div>
                                            <dt class="text-slate-500">Punti</dt>
                                            <dd class="text-lg font-bold text-navy">{{ $details[$entry->id]['points'] }}</dd>
                                        </div>
                                        <div>
                                            <dt class="text-slate-500">Creato il</dt>
                                            <dd class="font-semibold text-navy">{{ $entry->created_at->timezone('Europe/Rome')->format('d/m/Y') }}</dd>
                                        </div>
                                    </dl>
                                </div>
                            </a>
                            {{-- Per vincere resta in classifica: l'avviso è solo per la maglia nera. --}}
                            @unless ($isWin)
                                @include('entries.partials.stale-alert', [
                                    'count' => $details[$entry->id]['staleCount'],
                                    'locked' => ! $tournament->predictionsEditable(),
                                    'link' => route('entries.bracket', $entry),
                                    'class' => 'mt-2',
                                ])
                            @endunless
                        </li>
                    @endforeach
                </ul>
            </section>
        @empty
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">Non hai ancora nessun pronostico.</p>
                <p class="mt-1 text-base text-slate-600">Crea il tuo primo pronostico: per vincere o per la maglia nera.</p>
                @if ($canCreate)
                    <a href="{{ route('entries.create') }}"
                       class="mt-4 inline-block rounded-lg bg-gold px-4 py-3 font-bold text-navy">Crea pronostico</a>
                @endif
            </div>
        @endforelse
    </div>
</div>
@endsection
