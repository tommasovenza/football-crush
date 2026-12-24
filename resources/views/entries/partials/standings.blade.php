{{-- Classifica del girone calcolata dai pronostici della schedina. --}}
@if ($rows)
    <div class="border-t-2 border-navy px-3 py-3 sm:px-4">
        <h3 class="mb-2 text-sm font-bold uppercase tracking-wide text-navy">{{ $title ?? 'La tua classifica' }}</h3>
        <table class="w-full text-base">
            <thead>
                <tr class="text-sm uppercase text-slate-500">
                    <th class="w-8 py-1 text-left font-semibold">#</th>
                    <th class="py-1 text-left font-semibold">Squadra</th>
                    <th class="w-8 py-1 text-center font-semibold" title="Partite giocate">G</th>
                    <th class="w-10 py-1 text-center font-semibold" title="Differenza reti">DR</th>
                    <th class="w-8 py-1 text-center font-semibold" title="Gol fatti">GF</th>
                    <th class="w-10 py-1 text-center font-semibold" title="Punti">Pt</th>
                </tr>
            </thead>
            <tbody>
                {{-- Nessuna partita pronosticata nel girone: nessuna squadra evidenziata. --}}
                @php($anyPlayed = collect($rows)->sum('played') > 0)
                @foreach ($rows as $i => $row)
                    @php($position = $i + 1)
                    @php($qualified = $position <= $tournament->qualifiers_per_group)
                    @php($isThird = $tournament->best_thirds > 0 && $position === $tournament->qualifiers_per_group + 1)
                    {{-- $thirdQualifies: null = non si sa ancora (girone singolo), true/false = deciso dal riepilogo --}}
                    @php($qualified = $qualified || ($isThird && ($thirdQualifies ?? null) === true))
                    @php($maybeThird = ! $qualified && $isThird && ($thirdQualifies ?? null) === null)
                    @php($qualified = $qualified && $anyPlayed)
                    @php($maybeThird = $maybeThird && $anyPlayed)
                    <tr class="border-t border-slate-100 {{ $qualified ? 'bg-pitch/5' : '' }}" @if ($qualified) data-qualified @endif>
                        <td class="py-2">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full text-sm font-bold
                                {{ $qualified ? 'bg-pitch text-white' : ($maybeThird ? 'bg-gold text-navy' : 'text-slate-500') }}">
                                {{ $position }}
                            </span>
                        </td>
                        <td class="py-2">
                            <div class="flex min-w-0 items-center gap-2">
                                <span class="fi fi-{{ $row['team']->flag_code }} shrink-0 rounded-sm shadow-sm"></span>
                                <span class="min-w-0 font-semibold leading-tight text-navy">{{ $row['team']->name }}</span>
                            </div>
                        </td>
                        <td class="py-2 text-center text-slate-600">{{ $row['played'] }}</td>
                        <td class="py-2 text-center text-slate-600">{{ $row['goal_difference'] > 0 ? '+' : '' }}{{ $row['goal_difference'] }}</td>
                        <td class="py-2 text-center text-slate-600">{{ $row['goals_for'] }}</td>
                        <td class="py-2 text-center text-base font-bold text-navy">{{ $row['points'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p class="mt-2 flex flex-wrap gap-x-4 gap-y-1 text-sm text-slate-500">
            <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-pitch"></span>Passa il turno</span>
            @if ($tournament->best_thirds > 0 && ($thirdQualifies ?? null) === null)
                <span><span class="mr-1 inline-block h-2 w-2 rounded-full bg-gold"></span>Può passare tra le migliori terze</span>
            @endif
        </p>
    </div>
@endif
