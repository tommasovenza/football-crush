{{-- Avviso delle partite del tabellone da ricontrollare. $count, $locked; $link: indirizzo del tabellone, se si è in un'altra pagina. --}}
@if ($count > 0)
    <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="alert" data-stale-alert>
        @if ($locked)
            <p class="font-bold text-navy">⚠️ {{ $count === 1 ? '1 partita del tabellone è rimasta' : "$count partite del tabellone sono rimaste" }} da ricontrollare</p>
        @else
            <p class="font-bold text-navy">⚠️ {{ $count === 1 ? '1 partita del tabellone' : "$count partite del tabellone" }} da ricontrollare</p>
            <p class="mt-1 text-sm text-slate-700">Le squadre sono cambiate: compila di nuovo {{ $count === 1 ? 'la partita segnata' : 'le partite segnate' }} prima della scadenza.</p>
        @endif
        <p class="mt-1 text-sm text-slate-700">
            Una partita rimasta da ricontrollare alla scadenza <strong>vale come non compilata</strong>:
            zero punti per la partita e zero punti, nei turni dopo, per le squadre che da lì sarebbero andate avanti.
        </p>
        @isset($link)
            <a href="{{ $link }}" class="mt-2 inline-block py-2 font-bold text-pitch underline">Vai al tabellone &rarr;</a>
        @endisset
    </div>
@endif
