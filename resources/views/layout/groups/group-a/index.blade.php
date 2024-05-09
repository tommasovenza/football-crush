@extends('layout.app')

@section('page_title')
    Girone A
@endsection

@section('content')
    <div class="container">

        <h1>Girone A</h1>
        <div class="group-header mb-4">
            <div class="group-name"></div>

            <div class="nav-other-group">
                <a href="{{ route('group-b')}}">Girone B <i class="fa fa-chevron-right" aria-hidden="true"></i></a> 
            </div>
        </div>
        
        <table>
            <thead>
                <tr>
                    <th>Team Name</th>
                    <th>Punti</th>
                    <th>Giocate</th>
                    <th>Vinte</th>
                    <th>Pareggiate</th>
                    <th>Perse</th>
                    <th>Goal Segnati</th>
                    <th>Goal Subiti</th>
                    <th>Differenza Reti</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($data_group_a as $item)
                <tr>
                    <td class="group-item first"><span class="team-name">{{ ucfirst($item->team_name) }}</span><img src="{{ asset("/images/flags/{$item->team_name}.png")}}" alt="{{ $item->team_name }}"></td>
                    <td class="group-item">{{ $item->points }}</td>
                    <td class="group-item">{{ $item->matches_played }}</td>
                    <td class="group-item">{{ $item->wins }}</td>
                    <td class="group-item">{{ $item->draws }}</td>
                    <td class="group-item">{{ $item->losses }}</td>
                    <td class="group-item">{{ $item->goals_scored }}</td>
                    <td class="group-item">{{ $item->goals_conceded }}</td>
                    <td class="group-item">{{ $item->goal_difference }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection