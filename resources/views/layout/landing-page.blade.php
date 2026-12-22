@extends('layout.app')

@section('page_title')
    {{ auth()->user()->name }} landing page
@endsection

@section('content')
    <div class="container">
        <h1 class="text-lg">Ciao {{ auth()->user()->name }}</h1>
        <p>Il nuovo gioco è in arrivo: a breve potrai compilare le tue schedine.</p>
    </div>
@endsection