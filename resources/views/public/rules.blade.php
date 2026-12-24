@extends('layout.app')

@section('page_title', 'Regolamento · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <article class="mx-auto w-full max-w-2xl space-y-8">
        <header>
            <p class="text-sm font-semibold uppercase tracking-wide text-pitch">Regolamento</p>
            <h1 class="text-3xl font-bold text-navy sm:text-4xl">Come si gioca</h1>
            <p class="mt-2 text-slate-600">
                Si compila tutto <strong>prima del torneo</strong>: gironi e tabellone.
                I pronostici si chiudono al fischio d'inizio della prima partita.
            </p>
        </header>

        @if ($tournament)
            <section class="rounded-xl bg-navy p-4 text-white shadow-sm" aria-labelledby="formato">
                <h2 id="formato" class="text-lg font-bold">
                    <span class="text-gold">{{ $tournament->name }} {{ $tournament->edition }}</span> · il formato
                </h2>
                <dl class="mt-3 grid grid-cols-2 gap-3 text-base sm:grid-cols-4">
                    <div><dt class="text-white/70">Gironi</dt><dd class="text-2xl font-bold">{{ $tournament->groups_count }}</dd></div>
                    <div><dt class="text-white/70">Passano per girone</dt><dd class="text-2xl font-bold">{{ $tournament->qualifiers_per_group }}</dd></div>
                    <div><dt class="text-white/70">Migliori terze</dt><dd class="text-2xl font-bold">{{ $tournament->best_thirds ?: 'nessuna' }}</dd></div>
                    <div>
                        <dt class="text-white/70">Chiusura pronostici</dt>
                        <dd class="font-bold">
                            {{ $tournament->predictions_close_at?->timezone('Europe/Rome')->locale('it')->translatedFormat('j M Y, H:i') ?? 'da definire' }}
                        </dd>
                    </div>
                </dl>
                <a href="{{ route('tournament') }}" class="mt-2 inline-flex min-h-11 items-center font-semibold text-gold underline">Gironi e calendario &rarr;</a>
            </section>
        @endif

        <section class="space-y-3" aria-labelledby="pronostici">
            <h2 id="pronostici" class="text-2xl font-bold text-navy">Pronostici</h2>
            <p class="text-slate-700">Ogni giocatore compila <strong>uno o due pronostici</strong> e per ognuno sceglie lo scopo:</p>
            <div class="grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border-2 border-pitch bg-white p-4">
                    <p class="font-bold text-pitch">🏆 Per vincere</p>
                    <p class="text-base text-slate-700">Conta nella classifica principale: vince chi fa <strong>più</strong> punti.</p>
                </div>
                <div class="rounded-xl border-2 border-navy bg-white p-4">
                    <p class="font-bold text-navy">🖤 Per perdere</p>
                    <p class="text-base text-slate-700">Conta per la <strong>maglia nera</strong>: vince chi fa <strong>meno</strong> punti.</p>
                </div>
            </div>
            <p class="text-base text-slate-600">Due pronostici per vincere competono nella stessa classifica, come due giocatori diversi.</p>
            <div class="rounded-xl border-l-4 border-gold bg-gold/10 p-4 text-slate-700">
                <p class="font-bold text-navy">Solo pronostici completi</p>
                <p class="mt-1">
                    Entra in classifica, principale o maglia nera, solo il pronostico che alla scadenza ha un risultato per
                    <strong>ogni partita</strong>, gironi e tabellone. Se alla scadenza restano partite da ricontrollare:
                </p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>il pronostico <strong>per vincere</strong> resta in classifica, con zero punti per quelle partite;</li>
                    <li>il pronostico <strong>per perdere</strong> è escluso dalla maglia nera.</li>
                </ul>
            </div>
            <div class="rounded-xl bg-slate-100 p-4 text-base text-slate-700">
                <p class="font-bold text-navy">Spareggi</p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>Classifica principale: a pari punti vince chi ha indovinato più risultati esatti.</li>
                    <li>Maglia nera: a pari punti vince chi ha indovinato meno esiti (1 X 2).</li>
                </ul>
            </div>
        </section>

        <section class="space-y-3" aria-labelledby="gironi">
            <h2 id="gironi" class="text-2xl font-bold text-navy">Fase a gironi</h2>
            <p class="text-slate-700">Per ogni partita si mette il risultato, per esempio 2-1.</p>
            @include('public.partials.points-table', [
                'head' => ['Cosa indovini', 'Punti'],
                'rows' => [
                    ['Esito (1 X 2)', '18'],
                    ['Gol di una squadra (per ciascuna)', '3'],
                    ['Differenza reti', '6'],
                    ['Risultato esatto', '30'],
                ],
                'strong' => 3,
            ])
            @include('public.partials.example', ['slot' => 'Pronostico <strong>2-1</strong>, finisce <strong>3-2</strong>: esito (18) + differenza (6) = <strong>24 punti</strong>.'])
            @include('public.partials.example', ['slot' => 'Pronostico <strong>1-1</strong>, finisce <strong>2-1</strong>: gol di una squadra (3) = <strong>3 punti</strong>.'])
            @include('public.partials.example', ['slot' => 'Pronostico <strong>2-0</strong>, finisce <strong>2-0</strong>: risultato esatto = <strong>30 punti</strong>.'])

            <h3 class="pt-2 text-lg font-bold text-navy">Le classifiche dei gironi</h3>
            <p class="text-slate-700">
                Dai risultati pronosticati escono le classifiche dei gironi del giocatore, ordinate per punti,
                differenza reti e gol fatti. A parità decidono i criteri ufficiali del torneo (UEFA per gli Europei,
                FIFA per i Mondiali), poi il ranking FIFA, poi l'ordine alfabetico.
            </p>
            <p class="text-slate-700">Passano le prime di ogni girone e, se il torneo lo prevede, le migliori terze:</p>
            @include('public.partials.points-table', [
                'head' => ['Torneo', 'Per girone', 'Terze'],
                'rows' => [
                    ['Mondiali femminili 2027', '2', '—'],
                    ['Europei (24 squadre)', '2', '4'],
                ],
            ])
        </section>

        <section class="space-y-3" aria-labelledby="tabellone">
            <h2 id="tabellone" class="text-2xl font-bold text-navy">Tabellone</h2>
            <p class="text-slate-700">
                Il tabellone nasce dalle classifiche dei gironi del giocatore. Per ogni partita si mette il risultato
                <strong>al 120'</strong>, rigori esclusi:
            </p>
            <ul class="list-disc space-y-1 pl-5 text-slate-700">
                <li><strong>pareggio</strong> → si va ai rigori: si sceglie chi passa;</li>
                <li><strong>vittoria</strong> → si sceglie se arriva nei 90' o ai supplementari.</li>
            </ul>
            <div class="rounded-xl border-l-4 border-gold bg-gold/10 p-4 text-slate-700">
                <p class="font-bold text-navy">Partite da ricontrollare</p>
                <p class="mt-1">
                    Se si cambia un girone o chi passa in una partita, alcune sfide già compilate possono avere squadre
                    diverse: il gioco le segnala e vanno compilate di nuovo. Una partita rimasta da ricontrollare alla
                    scadenza <strong>vale come non compilata</strong>:
                </p>
                <ul class="mt-1 list-disc space-y-1 pl-5">
                    <li>zero punti per quella partita;</li>
                    <li>zero punti, nei turni dopo, per le squadre che da lì sarebbero andate avanti.</li>
                </ul>
            </div>

            <h3 class="pt-2 text-lg font-bold text-navy">1. Squadre arrivate al turno</h3>
            <p class="text-slate-700">
                Per ogni squadra messa in un turno che a quel turno <strong>ci arriva davvero</strong>, contro chiunque,
                si prendono punti. Si sommano turno dopo turno. La posizione nel girone non conta.
            </p>
            @include('public.partials.points-table', [
                'head' => ['La squadra arriva davvero…', 'Punti'],
                'rows' => [
                    ['agli ottavi', '9'],
                    ['ai quarti', '18'],
                    ['in semifinale', '27'],
                    ['in finale', '36'],
                    ['nella finale 3° posto', '36'],
                ],
            ])
            @include('public.partials.example', ['slot' => "Porto l'Italia in semifinale e nella realtà ci arriva, anche battendo avversari diversi: 9 + 18 + 27 = <strong>54 punti</strong>."])

            <h3 class="pt-2 text-lg font-bold text-navy">2. Partite indovinate</h3>
            <p class="text-slate-700">
                Se una partita è <strong>la stessa sfida</strong> della realtà (stesse squadre, stesso turno) si prendono
                anche i punti del risultato, come nei gironi, più <strong>6</strong> se si indovina come finisce
                (nei 90', ai supplementari o ai rigori). I punti si moltiplicano per turno:
            </p>
            @include('public.partials.points-table', [
                'head' => ['Turno', 'Molt.', 'Max'],
                'rows' => [
                    ['Ottavi', '×1', '36'],
                    ['Quarti', '×2', '72'],
                    ['Semifinali', '×3', '108'],
                    ['Finale 1° e 3° posto', '×4', '144'],
                ],
            ])

            <h3 class="pt-2 text-lg font-bold text-navy">3. Podio</h3>
            @include('public.partials.points-table', [
                'head' => ['Indovini…', 'Extra'],
                'rows' => [
                    ['🥇 la vincitrice', '100'],
                    ['🥈 la seconda', '50'],
                    ['🥉 la terza', '25'],
                ],
            ])
        </section>
    </article>
</div>
@endsection
