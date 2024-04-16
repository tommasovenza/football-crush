@extends('layout.app')

@section('page_title')
    Index Euro 2024 Matches
@endsection

@section('content')
    <div class="container">
        <div class="first-day">
            <ul>
                <li><a href="{{ route('insert-first-match') }}">Prima Sfida</a></li>
                <li><a href="{{ route('15-june-matches') }}">15 Giugno</a></li>
            </ul>
        </div>
    </div>
@endsection