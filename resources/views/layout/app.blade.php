<!DOCTYPE html>
<html lang="it">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        {{-- TOKEN --}}
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Favicon --}}
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
        {{-- PWA --}}
        <link rel="manifest" href="{{ asset('manifest.json') }}" />
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}" />
        <meta name="theme-color" content="#0A2A6B" />
        {{-- Title Pages --}}
        <title>@yield('page_title', 'Football Crush')</title>
        {{-- Vite Includes for Frontend Developement: Sass, JS --}}
        @vite([
            'resources/scss/app.scss', 
            'resources/css/app.css', 
            'resources/js/app.js'
        ]) 
    </head>
    <body>
    {{-- Header --}}
    @php($navLinks = array_filter([
        ['route' => 'tournament', 'label' => 'Torneo'],
        ['route' => 'leaderboard', 'label' => 'Classifica'],
        ['route' => 'rules', 'label' => 'Regole'],
        auth()->check() ? ['route' => 'entries.index', 'label' => 'I miei pronostici'] : null,
        auth()->check() ? ['route' => 'entries.create', 'label' => 'Crea pronostico'] : null,
        auth()->check() ? ['route' => 'profile.show', 'label' => 'Profilo'] : null,
        auth()->user()?->can('admin') ? ['route' => 'admin.index', 'label' => 'Admin'] : null,
    ]))
    <header class="site-header sticky top-0 z-40 bg-navy text-white shadow-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-4 py-2">
            <a href="/" class="flex shrink-0 items-center" aria-label="Football Crush, home">
                <img src="{{ asset('images/logo-testata.png') }}" alt="Football Crush" class="h-12 w-auto">
            </a>

            {{-- Desktop --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Menu principale">
                @foreach ($navLinks as $link)
                    <a href="{{ route($link['route']) }}"
                       class="rounded-lg px-3 py-2 text-sm font-semibold transition hover:bg-white/10 {{ request()->routeIs($link['route']) ? 'text-gold' : '' }}">{{ $link['label'] }}</a>
                @endforeach
                @auth
                    <form method="POST" action="/logout" class="ml-2">
                        @csrf
                        <button type="submit" class="rounded-lg border-2 border-white/40 px-3 py-1.5 text-sm font-semibold hover:border-gold hover:text-gold">Esci</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg px-3 py-2 text-sm font-semibold hover:bg-white/10">Accedi</a>
                    <a href="{{ route('register') }}" class="ml-1 rounded-lg bg-gold px-3 py-2 text-sm font-bold text-navy">Registrati</a>
                @endauth
            </nav>

            {{-- Mobile: menu a tendina senza JavaScript --}}
            <details class="relative lg:hidden">
                <summary class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg text-2xl hover:bg-white/10" aria-label="Apri il menu">&#9776;</summary>
                <nav class="absolute right-0 mt-2 w-60 overflow-hidden rounded-xl bg-white text-navy shadow-xl" aria-label="Menu principale">
                    @auth
                        <p class="border-b border-slate-100 px-4 py-2 text-sm text-slate-600">Ciao {{ auth()->user()->name }}</p>
                    @endauth
                    @foreach ($navLinks as $link)
                        <a href="{{ route($link['route']) }}" class="block px-4 py-3 font-semibold hover:bg-slate-50 {{ request()->routeIs($link['route']) ? 'text-pitch' : '' }}">{{ $link['label'] }}</a>
                    @endforeach
                    <div class="border-t border-slate-100">
                        @auth
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-3 text-left font-semibold hover:bg-slate-50">Esci</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="block px-4 py-3 font-semibold hover:bg-slate-50">Accedi</a>
                            <a href="{{ route('register') }}" class="block bg-gold px-4 py-3 font-bold">Registrati</a>
                        @endauth
                    </div>
                </nav>
            </details>
        </div>
    </header>

    {{-- Main --}}
    <main>
        {{-- View Output --}}
        @yield('content')
    </main>
    {{-- this is banner includes that is shows only if session() has a message --}}
    @include('layout.partials._banner')
    {{-- footer --}}
    <footer class="mt-12 bg-slate-100 px-4 py-6 text-center text-base text-slate-600">
        Fatto con ⚽ da <a href="https://tommasovenza.com" target="_blank" rel="noopener" class="font-bold text-navy underline">Tommaso Venza</a>
        <p><a href="{{ route('privacy') }}" class="inline-flex min-h-11 items-center px-4 font-semibold text-navy underline">Privacy</a></p>
    </footer>
</body>
</html>
