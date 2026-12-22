@extends('layout.app')

@section('page_title', 'Football Crush · '.auth()->user()->name)

@section('content')
    @include('layout.partials._start')
@endsection
