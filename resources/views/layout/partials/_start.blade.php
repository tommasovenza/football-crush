{{-- Ingresso: logo, torneo e regole per tutti, schedine per chi è loggato. --}}
<div class="px-4 py-8 sm:py-14">
    <div class="mx-auto w-full max-w-2xl text-center">
        <img src="{{ asset('images/logo.png') }}" alt="Football Crush" style="width: 9rem; height: 9rem" class="mx-auto">
        @auth
            <h1 class="mt-4 text-3xl font-bold text-navy">Ciao {{ auth()->user()->name }}</h1>
        @else
            <h1 class="mt-4 text-3xl font-bold text-navy">Football <span class="text-pitch">Crush</span></h1>
        @endauth
        <p class="mt-2 text-slate-600">Pronostica gironi e tabellone prima del fischio d'inizio e sfida gli amici.</p>

        @if ($activeTournament = \App\Models\Tournament::active())
            <p class="mt-4 inline-block rounded-full bg-navy px-4 py-1 text-sm font-bold text-gold">{{ $activeTournament->name }} {{ $activeTournament->edition }}</p>
        @endif

        <div class="mt-6 grid gap-3 sm:grid-cols-2">
            @auth
                <a href="{{ route('entries.create') }}" class="rounded-xl bg-gold px-4 py-4 text-lg font-bold text-navy shadow-sm">Crea pronostico</a>
                <a href="{{ route('entries.index') }}" class="rounded-xl border-2 border-navy px-4 py-4 text-lg font-bold text-navy">I miei pronostici</a>
            @endauth
            <a href="{{ route('tournament') }}" class="rounded-xl bg-navy px-4 py-4 text-lg font-bold text-white">Torneo</a>
            <a href="{{ route('rules') }}" class="rounded-xl bg-pitch px-4 py-4 text-lg font-bold text-white">Regole</a>
        </div>

        @guest
            <p class="mt-6 text-sm text-slate-600">
                <a href="{{ route('register') }}" class="font-bold text-pitch underline">Registrati</a> o
                <a href="{{ route('login') }}" class="font-bold text-pitch underline">accedi</a> per compilare le tue schedine.
            </p>
        @endguest
    </div>
</div>
