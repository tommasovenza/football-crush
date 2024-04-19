@extends('layout.app')

@section('page_title')
    14 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-14-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>14 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Germania</span>
                                <img class="flag" src="{{ asset('images/flags/germania.png') }}" alt="germany">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-germany"></label>
                                    <input type="number" name="germany" id="goal-germany" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-scotland"></label>
                                    <input type="number" name="scotland" id="goal-scotland" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/scozia.png') }}" alt="scotland">
                                <span class="guest-team">Scozia</span>
                            </div>
                        </li>
                        @error('germany')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('scotland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                    </ul>
                </div>

                <div class="wrapper-form-btn m-4">
                    <div class="btn-wrapper mt-4">
                        <button type="submit" class="btn btn-submit">Save</button>
                    </div>
                </div> 
            </form>
        </div>
    </div>
@endsection