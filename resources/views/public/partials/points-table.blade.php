{{-- Tabella a due o tre colonne leggibile da telefono. $head: intestazioni, $rows: righe; $strong: indice della riga in evidenza. --}}
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
    <table class="w-full text-sm sm:text-base">
        <thead class="bg-navy text-left text-xs uppercase tracking-wide text-white">
            <tr>
                @foreach ($head as $i => $h)
                    <th class="px-3 py-2 font-semibold {{ $i > 0 ? 'text-right' : '' }}">{{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach ($rows as $r => $row)
                <tr class="{{ ($strong ?? null) === $r ? 'bg-gold/20 font-bold' : '' }}">
                    @foreach ($row as $i => $cell)
                        <td class="px-3 py-2 {{ $i > 0 ? 'text-right font-bold text-navy whitespace-nowrap' : 'text-slate-700' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
