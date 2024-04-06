<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        {{-- TOKEN --}}
        <meta name="csrf-token" content="{{ csrf_token() }}">
        {{-- Favicon --}}
        {{-- <link rel="icon" href="{{ asset('favicon.ico') }}" /> --}}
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
    <body>{{--remove this class from body tab class="mb-48" --}}

    {{-- Header --}}
    <header class="header">
        <div class="logo">
            FootBall Crush
        </div>
        <div class="navigation">
                <ul class="menu">
                    @auth
                    <li>
                        <span>Welcome {{ auth()->user()->name }}</span>
                    </li>
                    <li><a href="{{ route('rules') }}">Le regole</a></li>
                    <li><a href="{{ route('team-groups') }}">I gironi</a></li>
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
    
            <div class="section-1">
                <ul>
                    <li><a href="#">Item 1</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                </ul>
            </div>
    
            <div class="section-2">
                <ul>
                    <li><a href="#">Item 1</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                </ul>
            </div>
    
            <div class="section-3">
                <ul>
                    <li><a href="#">Item 1</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                </ul>
            </div>
    
            <div class="section-4">
                <ul>
                    <li><a href="#">Item 1</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                    <li><a href="#">Item</a></li>
                </ul>
            </div>
        </div>
    </footer>
</body>
</html>
