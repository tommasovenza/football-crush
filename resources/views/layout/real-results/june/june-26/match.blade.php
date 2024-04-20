@extends('layout.app')

@section('page_title')
    26 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-15-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>26 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- Group E --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Slovacchia</span>
                                <img class="flag" src="{{ asset('images/flags/slovacchia.png') }}" alt="romania">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-slovakia"></label>
                                    <input type="number" name="slovakia" id="goal-slovakia" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-romania"></label>
                                    <input type="number" name="romania" id="goal-romania" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/romania.png') }}" alt="romania">
                                <span class="guest-team">Romania</span>
                            </div>
                        </li>
                        @error('slovakia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('romania')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Ucraina</span>
                                <img class="flag" src="{{ asset('images/flags/ucraina.png') }}" alt="ukraine">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-ukraine"></label>
                                    <input type="number" name="ukraine" id="goal-ukraine" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-belgium"></label>
                                    <input type="number" name="belgium" id="goal-belgium" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/belgio.png') }}" alt="belgium">
                                <span class="guest-team">Belgio</span>
                            </div>
                        </li>
                        @error('ukraine')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('belgium')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror   

                        {{-- Group F --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Georgia</span>
                                <img class="flag" src="{{ asset('images/flags/georgia.png') }}" alt="georgia">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-georgia"></label>
                                    <input type="number" name="georgia" id="goal-georgia" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-portugal"></label>
                                    <input type="number" name="portugal" id="goal-portugal" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/portogallo.png') }}" alt="portugal">
                                <span class="guest-team">Portogallo</span>
                            </div>
                        </li>
                        @error('georgia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('portugal')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Rep. Ceca</span>
                                <img class="flag" src="{{ asset('images/flags/rep. ceca.png') }}" alt="czech">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-czech"></label>
                                    <input type="number" name="czech" id="goal-czech" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-turkey"></label>
                                    <input type="number" name="turkey" id="goal-turkey" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/turchia.png') }}" alt="turkey">
                                <span class="guest-team">Turchia</span>
                            </div>
                        </li>
                        @error('czech')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('turkey')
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