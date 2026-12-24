@extends('layout.app')

@section('page_title', 'Privacy · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <article class="mx-auto w-full max-w-2xl space-y-8 text-slate-700">
        <header>
            <h1 class="text-3xl font-bold text-navy sm:text-4xl">Privacy</h1>
            <p class="mt-2">
                Football Crush è un gioco tra amici, gestito da Tommaso Venza. Raccogliamo solo i dati che servono per giocare.
                Niente pubblicità e niente statistiche sulle tue visite.
            </p>
        </header>

        <section class="space-y-3" aria-labelledby="dati">
            <h2 id="dati" class="text-2xl font-bold text-navy">Quali dati e perché</h2>
            <dl class="divide-y divide-slate-100 rounded-xl border border-slate-200 bg-white px-4 shadow-sm">
                @foreach ([
                    'Nome' => 'Per salutarti nel sito. Gli altri giocatori non lo vedono.',
                    'Email' => 'Per accedere e per reimpostare la password. Gli altri giocatori non la vedono.',
                    'Password' => 'Per accedere. La salviamo cifrata: nessuno può leggerla, nemmeno noi.',
                    'Pronostici' => 'Per calcolare i punti e la classifica.',
                    'Indirizzo IP e tipo di browser' => "Per tenerti collegato in sicurezza. Il collegamento scade dopo $sessionHours ".($sessionHours === 1 ? 'ora' : 'ore').' senza usare il sito, poi questi dati vengono cancellati.',
                ] as $name => $why)
                    <div class="py-3">
                        <dt class="font-bold text-navy">{{ $name }}</dt>
                        <dd class="mt-1">{{ $why }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="rounded-xl border-l-4 border-gold bg-gold/10 p-4" aria-labelledby="pubblico">
            <h2 id="pubblico" class="text-lg font-bold text-navy">Che cosa vedono tutti</h2>
            <p class="mt-1">
                A torneo iniziato la classifica è pubblica e mostra il nome che dai al pronostico, con i suoi punti.
                Se non vuoi farti riconoscere, scegli un nome di fantasia.
            </p>
        </section>

        <section class="space-y-3" aria-labelledby="cookie">
            <h2 id="cookie" class="text-2xl font-bold text-navy">Cookie</h2>
            <p>Usiamo solo cookie tecnici, che servono per restare collegati e proteggere i moduli. Nessun cookie di pubblicità.</p>
        </section>

        <section class="space-y-3" aria-labelledby="cancellare">
            <h2 id="cancellare" class="text-2xl font-bold text-navy">Come cancellare i tuoi dati</h2>
            <p>
                Teniamo i tuoi dati finché hai un account. Puoi eliminarlo quando vuoi, anche a torneo iniziato:
                @auth
                    apri il <a href="{{ route('profile.show') }}" class="font-bold text-pitch underline">profilo</a>
                @else
                    <a href="{{ route('login') }}" class="font-bold text-pitch underline">accedi</a>, apri il profilo
                @endauth
                e scegli "Elimina account". Cancelliamo account e pronostici, anche dalla classifica.
            </p>
        </section>

        <section class="space-y-3" aria-labelledby="contatto">
            <h2 id="contatto" class="text-2xl font-bold text-navy">Contatto</h2>
            <p>
                Per una domanda, per avere una copia dei tuoi dati o per correggerli,
                @if ($email)
                    scrivi a <a href="mailto:{{ $email }}" class="wrap-anywhere font-bold text-pitch underline">{{ $email }}</a>.
                @else
                    scrivi a chi gestisce il gioco.
                @endif
            </p>
            <p>Se pensi che i tuoi dati non siano trattati bene, puoi rivolgerti anche al Garante per la protezione dei dati personali.</p>
        </section>
    </article>
</div>
@endsection
