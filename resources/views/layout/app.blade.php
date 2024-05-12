<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        {{-- TOKEN --}}
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Favicon --}}
        <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}" />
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
    <header class="header">
        <div class="logo">
            <a href="/">FootBall Crush</a>
        </div>
        <div class="navigation">
                <ul class="menu">
                    @auth
                        <li>
                            <span>Welcome {{ auth()->user()->name }}</span>
                        </li>
                        <li>
                            <a href="{{ route('rules') }}">Le regole</a>
                        </li>
                        <li>
                            <a href="{{ route('team-groups') }}">I gironi</a>
                        </li>
                        <li>
                            <a href="{{ route('best-thirds')}}">see-best-thirds</a>
                        </li>
                    @if (auth()->user()->email === 'tommasovenza@gmail.com') 
                        <li>
                            <a href="{{ route('index-matches') }}">Inserisci i risultati reali</a>
                        </li>
                        <li>
                            <a href="{{ route('real-scoreboard') }}">Il tabellone composto</a>
                        </li>
                    @endif
                        <li>
                            <form method="POST" action="/logout">
                                @csrf
                                <button type="submit">
                                    <div class="hover:text-laravel">
                                        <i class="fa-solid fa-door-closed"></i>
                                        <span>Logout</span>
                                    </div>
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('rules') }}">Le regole</a></li>
                        <li><a href="{{ route('team-groups') }}">I gironi</a></li>
                        <li><a href="{{ route('scoreboard') }}">Il tabellone</a></li>
                        <li><a href="{{ route('register') }}">Sign In</a></li>
                        <li><a href="{{ route('login' )}}">Login</a></li>
                    @endauth
                </ul>
            </nav>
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
    <footer class="footer mt-12">
        <div class="footer-container">
            <div class="logo">
                <h1>FootBall Crush</h1>
            </div>
            <!-- Social Links -->
            <div class="social-links">
                <a href="https://www.facebook.com/tommibommi/" target="_blank"
                ><i class="fab fa-facebook-f"></i
                ></a>
                <a href="https://twitter.com/tommasovenza/" target="_blank"
                ><i class="fab fa-twitter"></i
                ></a>
                <a href="https://www.instagram.com/tommasovenza/" target="_blank"
                ><i class="fab fa-instagram"></i
                ></a>
                <a href="https://www.linkedin.com/in/tommasovenza/"><i class="fa-brands fa-linkedin"></i></a>
            </div>
        </div>
    </footer>
</body>
</html>
