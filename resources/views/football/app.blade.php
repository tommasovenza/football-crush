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
    {{-- @include('layout.components._header')  --}}
<main>
    {{-- View Output --}}
    @yield('content')
</main>
{{-- this is banner includes that is shows only if session() has a message --}}
{{-- @include('layout.components._banner') --}}
</body>
</html>
