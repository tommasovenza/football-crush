@extends('layout.app')

@section('page_title')
    Girone A
@endsection

@section('content')
    <div class="container">

        <h1>Girone A</h1>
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
                    <td class="group-item">{{ $item->matches_played ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->wins ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->draws ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->losses ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->goals_scored ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->goals_conceded ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->goal_difference ? 'null' : 0 }}</td>
                    <td class="group-item">{{ $item->points ? 'null' : 0 }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection