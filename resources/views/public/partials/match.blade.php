{{-- Una partita del calendario: orario italiano, squadre una sopra l'altra e risultato vero se giocata. --}}
<li class="relative px-3 py-3 sm:px-4">
    <p class="mb-1 text-sm font-semibold uppercase tracking-wide text-slate-500">
        @if ($match->slot && $match->stage->isKnockout())<span class="text-pitch">{{ $match->slot }}</span> · @endif
        {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
    </p>
    @if ($match->isPlayed())
        <span class="sr-only" data-score>Risultato: {{ $match->home_goals }}–{{ $match->away_goals }}</span>
    @endif
    @foreach (['home' => $match->homeTeam, 'away' => $match->awayTeam] as $side => $team)
        <div class="flex min-h-9 items-center gap-3">
            @include('entries.partials.team', ['team' => $team, 'source' => $match->{$side.'_source'}])
            @if ($match->isPlayed())
                <span class="w-8 shrink-0 text-center text-xl font-bold text-navy" aria-hidden="true">{{ $match->{$side.'_goals'} }}</span>
            @endif
        </div>
    @endforeach
    @if ($match->penaltyWinner())
        <p class="mt-1 text-base text-slate-600" data-penalties>{{ $match->stage->isFinal() ? 'Vince' : 'Passa' }} ai rigori: <strong>{{ $match->penaltyWinner()->name }}</strong></p>
    @endif
</li>
