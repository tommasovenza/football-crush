@extends('layout.app')

@section('page_title')
    {{ auth()->user()->name }} landing page
@endsection

@section('content')
    <div class="container">
        <h1 class="text-lg">Ciao {{ auth()->user()->name }}</h1>
        <a href="{{ route('entries.create') }}" class="mt-4 inline-block rounded-lg bg-gold px-4 py-3 font-bold text-navy">Crea pronostico</a>
    </div>
@endsection