{{-- Una partita dell'elenco admin. Squadre una sopra l'altra: da telefono i nomi si leggono interi. --}}
@php
    $needsResult = $match->needsResult();
    $editable = $match->hasTeams();
@endphp
<li class="relative px-3 py-3 sm:px-4 {{ $editable ? 'hover:bg-slate-50' : '' }} {{ $needsResult ? 'bg-gold/10' : '' }}" data-slot="{{ $match->slot }}">
    <div class="mb-2 flex items-center justify-between gap-2 text-sm font-semibold">
        <p class="uppercase tracking-wide text-slate-500">
            <span class="text-pitch">{{ $match->stage->isFinal() ? $match->stage->label() : $match->slot }}</span> ·
            {{ $match->kickoff_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('D j M · H:i') ?? 'Data da definire' }}
        </p>
        @if ($needsResult)
            <span class="shrink-0 rounded-full bg-gold px-2 py-1 font-bold text-navy" data-needs-result>Da inserire</span>
        @elseif (! $match->hasTeams())
            <span class="shrink-0 text-slate-500">Squadre da definire</span>
        @endif
    </div>
    @foreach (['home' => $match->homeTeam, 'away' => $match->awayTeam] as $side => $team)
        <div class="flex min-h-9 items-center gap-3">
            @include('entries.partials.team', ['team' => $team, 'source' => $match->{$side.'_source'}])
            <span class="w-8 shrink-0 text-center text-lg font-bold text-navy">{{ $match->isPlayed() ? $match->{$side.'_goals'} : '–' }}</span>
        </div>
    @endforeach
    @if ($match->penaltyWinner())
        <p class="text-base text-slate-600">{{ $match->stage->isFinal() ? 'Vince' : 'Passa' }} ai rigori: <strong>{{ $match->penaltyWinner()->name }}</strong></p>
    @endif
    @if ($editable)
        {{-- Si tocca tutta la riga. --}}
        <a href="{{ route('admin.matches.show', $match) }}" class="mt-1 flex min-h-11 items-center justify-end text-base font-bold text-pitch after:absolute after:inset-0"
           aria-label="{{ $match->isPlayed() ? 'Correggi' : 'Inserisci' }} {{ $match->homeTeam->name }}–{{ $match->awayTeam->name }}">{{ $match->isPlayed() ? 'Correggi' : 'Inserisci' }} &rsaquo;</a>
    @endif
</li>
