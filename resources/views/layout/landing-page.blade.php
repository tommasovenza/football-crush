@extends('layout.app')

@section('page_title')
    {{ auth()->user }} landing page
@endsection

@section('content')
    <div class="container">
        <h1 class="text-lg">Hello {{ auth()->user }}</h1>

        <a href="{{ route('start')}}">Start playing</a>
    </div>
@endsectionz