@extends('layout.app')

@section('page_title')
    18 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-18-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>18 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- Group F --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Turchia</span>
                                <img class="flag" src="{{ asset('images/flags/turchia.png') }}" alt="turkey">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-turkey"></label>
                                    <input type="number" name="turkey" id="goal-turkey" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-georgia"></label>
                                    <input type="number" name="georgia" id="goal-georgia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/georgia.png') }}" alt="georgia">
                                <span class="guest-team">Georgia</span>
                            </div>
                        </li>
                        @error('turkey')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('georgia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Portogallo</span>
                                <img class="flag" src="{{ asset('images/flags/portogallo.png') }}" alt="portugal">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-portugal"></label>
                                    <input type="number" name="portugal" id="goal-portugal" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-czech"></label>
                                    <input type="number" name="czech" id="goal-czech" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/rep. ceca.png') }}" alt="czech_republic">
                                <span class="guest-team">Rep. Ceca</span>
                            </div>
                        </li>
                        @error('portugal')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('czech')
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