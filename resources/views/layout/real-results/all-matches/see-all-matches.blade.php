@extends('layout.app')

@section('page_title')
    Index Euro 2024 Matches
@endsection

@section('content')
    <div class="container">
        <div class="first-day">
            {{-- {{ $match->played === true ? 'd-none' : '' }} --}}
            {{-- <ul>
                <li class="mb-2"><a href="{{ route('insert-first-match') }}">Prima Sfida</a></li>
                <li class="mb-2"><a href="{{ route('15-june-matches') }}">15 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('16-june-matches') }}">16 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('17-june-matches') }}">17 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('18-june-matches') }}">18 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('19-june-matches') }}">19 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('20-june-matches') }}">20 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('21-june-matches') }}">21 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('22-june-matches') }}">22 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('23-june-matches') }}">23 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('24-june-matches') }}">24 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('25-june-matches') }}">25 Giugno</a></li>
                <li class="mb-2"><a href="{{ route('26-june-matches') }}">26 Giugno</a></li>
            </ul> --}}

            <ul>
                {{-- @foreach ($matches as $index => $match) --}}
                @for ($i = 0; $i < count($matches); $i++)
                    @php
                        $counter = 0;
                        $counter = $i + 14;
                    @endphp
                    @if($matches[$i]->played !== 'true')
                        <li class="mb-2"><a href="{{ route("{$counter}-june-matches") }}">{{$matches[$i]->match}}</a></li>
                    @endif
                @endfor
                {{-- @endforeach --}}
            </ul>
        </div>
    </div>
@endsection