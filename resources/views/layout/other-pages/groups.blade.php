@extends('layout.app')

@section('page_title')
    I Gironi Europeo 2024
@endsection

@section('content')
    <div class="container">
        <h1>Questi sono i gironi di Euro 2024</h1>
        <div class="container-groups">
            <div class="groups-grid">
                <div class="group">
                    <div class="group-a">
                        <a href="{{ route('group-a') }}">Girone A</a>
                    </div>
                </div>
    
                <div class="group">
                    <div class="group-b">
                        <a href="{{ route('group-b') }}">Girone B</a>
                    </div>
                </div>
    
                <div class="group">
                    <div class="group-c">
                        <a href="{{ route('group-c') }}">Girone C</a>
                    </div>
                </div>
    
                <div class="group">
                    <div class="group-d">
                        <a href="{{ route('group-d') }}">Girone D</a>
                    </div>
                </div>
    
                <div class="group">
                    <div class="group-e">
                        <a href="{{ route('group-e') }}">Girone E</a>
                    </div>
                </div>
    
                <div class="group">
                    <div class="group-f">
                        <a href="{{ route('group-f') }}">Girone F</a>
                    </div>
                </div>
            </div>
        </div>
        {{-- <img src="{{ asset('images/groups/groups.png')}}" alt="gironi"> --}}
    </div>
@endsection