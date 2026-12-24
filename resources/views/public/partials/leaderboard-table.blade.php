{{-- Una classifica. $id, $title, $color, $hint, $rows (LeaderboardRow); $tiebreak: titolo della colonna dello spareggio, $count: suo campo in EntryScore.
     I ! servono contro gli stili globali delle tabelle in _team-groups.scss. --}}
<section id="{{ $id }}" class="mb-8 scroll-mt-20 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm" aria-labelledby="{{ $id }}-titolo">
    <h2 id="{{ $id }}-titolo" class="{{ $color }} px-4 py-3 text-lg font-bold text-white">{{ $title }}</h2>
    <p class="px-4 py-2 text-sm text-slate-600">{{ $hint }}</p>

    @if ($rows->isEmpty())
        <p class="border-t border-slate-100 px-4 py-6 text-center font-semibold text-navy">Nessun pronostico in questa classifica.</p>
    @else
        <table class="w-full table-fixed border-0!">
            <thead class="border-0!">
                <tr class="border-t border-slate-100 text-xs uppercase text-slate-500">
                    <th scope="col" class="w-12 py-2 text-center font-semibold"><span aria-hidden="true">#</span><span class="sr-only">Posizione</span></th>
                    <th scope="col" class="py-2 text-left font-semibold">Pronostico</th>
                    <th scope="col" class="w-16 py-2 text-center font-semibold">{{ $tiebreak }}</th>
                    <th scope="col" class="w-16 py-2 pr-3 text-right font-semibold">Punti</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    @php($isMine = auth()->check() && $row->entry->user_id === auth()->id())
                    <tr class="border-0! border-t! border-slate-100! {{ $isMine ? 'bg-gold/20' : '' }}" @if ($isMine) data-mine @endif>
                        <td class="px-0! py-3! text-center font-bold {{ $row->position === 1 ? 'text-lg text-pitch' : 'text-slate-600' }}">{{ $row->position }}</td>
                        <td class="py-3! pl-0! pr-2! text-left! text-base font-bold text-navy [overflow-wrap:anywhere] sm:text-lg">
                            {{ $row->entry->name }}
                            @if ($isMine)
                                <span class="ml-1 inline-block rounded-full bg-gold px-2 py-0.5 align-middle text-xs font-bold text-navy">Tuo</span>
                            @endif
                        </td>
                        <td class="px-0! py-3! text-center text-sm text-slate-600">{{ $row->score->{$count} }}</td>
                        <td class="py-3! pl-0! pr-3! text-right! text-lg font-bold text-navy">{{ $row->score->points }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</section>
