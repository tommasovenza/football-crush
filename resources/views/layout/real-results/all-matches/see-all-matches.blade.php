@extends('layout.app')

@section('page_title')
    Index Euro 2024 Matches
@endsection

@section('content')
    <div class="container">
        <div class="first-day">
            <ul>
                @if ($to_play_matches->isNotEmpty())
                   @for ($i = 0; $i < count($to_play_matches); $i++)
                        @php
                            $counter = 0;
                            $counter = $i + 14;
                        @endphp
                        @if($to_play_matches[$i]->played !== 'true')
                            <li class="mb-2"><a href="{{ route("{$counter}-june-matches") }}">{{$to_play_matches[$i]->match}}</a></li>
                        @endif
                    @endfor
                @else
                    <li>There are no first phase matches to play!</li>
                @endif
            </ul>
        </div>
    </div>
@endsection