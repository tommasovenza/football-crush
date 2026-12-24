{{-- Una partita del calendario: orario italiano, squadre e risultato vero se giocata. --}}
<li class="px-3 py-3 sm:px-4">
    <p class="mb-2 text-center text-xs font-semibold uppercase tracking-wide text-slate-500">
        @if ($match->slot && $match->stage->isKnockout())<span class="text-pitch">{{ $match->slot }}</span> · @endif
        {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
    </p>
    <div class="flex items-center gap-2">
        @include('entries.partials.team', ['team' => $match->homeTeam, 'source' => $match->home_source, 'align' => 'left'])
        @if ($match->isPlayed())
            <span class="shrink-0 rounded-lg bg-navy px-3 py-1 text-lg font-bold text-white" data-score>
                {{ $match->home_goals }}–{{ $match->away_goals }}
            </span>
        @else
            <span class="shrink-0 px-3 text-sm font-bold text-slate-400">vs</span>
        @endif
        @include('entries.partials.team', ['team' => $match->awayTeam, 'source' => $match->away_source, 'align' => 'right'])
    </div>
    @if ($match->penaltyWinner())
        <p class="mt-2 text-center text-sm text-slate-600" data-penalties>{{ $match->stage->isFinal() ? 'Vince' : 'Passa' }} ai rigori: <strong>{{ $match->penaltyWinner()->name }}</strong></p>
    @endif
</li>
