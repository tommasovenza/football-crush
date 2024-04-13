@extends('layout.app')

@section('page_title')
    {{ auth()->user()->name }} landing page
@endsection

@section('content')
    <div class="container">
        <h1 class="text-lg">Ciao {{ auth()->user()->name }}</h1>

        {{-- check if user can play --}}
        @if ($first_game_played === 'false')
            <a href="{{ route('start') }}">Fai il primo pronostico</a>
        @elseif($first_game_played === 'true' && $second_game_played === 'false') 
            <a href="#">Vai con il secondo pronostico</a>
        @else
            <p>{{ auth()->user()->name }} hai già inserito i tuoi pronostici e 
                non puoi più inserirne altri 😄</p>
        @endif
    </div>
@endsection