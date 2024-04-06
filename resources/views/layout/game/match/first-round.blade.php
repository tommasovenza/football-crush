@extends('layout.app')

@section('page_title')
    First Match
@endsection

@section('content')
    <div class="form-container">
        {{-- <h1 class="text-lg">Hello {{ auth()->user }}</h1> --}}

        <h1>First round</h1>
        <button class="btn btn-random">Risultati Casuali</button>

        <div class="form-wrapper">
            <form action="/save-first-round" method="POST" class="form">
                @method('POST')
                @csrf

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Germania</span>
                                <img class="flag" src="{{ asset('images/flags/germany.png') }}" alt="germany">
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
                                <img class="flag" src="{{ asset('images/flags/scotland.png') }}" alt="scotland">
                                <span class="ospite-team">Scozia</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Ungheria</span>
                                <img class="flag" src="{{ asset('images/flags/hungary.png') }}" alt="hungary">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-hungary"></label>
                                    <input type="number" name="hungary" id="goal-hungary" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-switzerland"></label>
                                    <input type="number" name="switzerland" id="goal-switzerland" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/switzerland.png') }}" alt="switzerland">
                                <span class="ospite-team">Svizzera</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Spagna</span>
                                <img class="flag" src="{{ asset('images/flags/spain.png') }}" alt="spain">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-spain"></label>
                                    <input type="number" name="spain" id="goal-spain" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-croatia"></label>
                                    <input type="number" name="croatia" id="goal-croatia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/croatia.png') }}" alt="croatia">
                                <span class="ospite-team">Croazia</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Italia</span>
                                <img class="flag" src="{{ asset('images/flags/italy.png') }}" alt="italy">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-italy"></label>
                                    <input type="number" name="italy" id="goal-italy" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-albania"></label>
                                    <input type="number" name="albania" id="goal-albania" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/albania.png') }}" alt="albania">
                                <span class="ospite-team">Albania</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Slovenia</span>
                                <img class="flag" src="{{ asset('images/flags/slovenia.png') }}" alt="slovenia">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-slovenia"></label>
                                    <input type="number" name="slovenia" id="goal-slovenia" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-denmark"></label>
                                    <input type="number" name="denmark" id="goal-denmark" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/denmark.png') }}" alt="denmark">
                                <span class="ospite-team">Danimarca</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Polonia</span>
                                <img class="flag" src="{{ asset('images/flags/poland.png') }}" alt="poland">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-poland"></label>
                                    <input type="number" name="poland" id="goal-poland" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-netherlands"></label>
                                    <input type="number" name="netherlands" id="goal-netherlands" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/netherlands.png') }}" alt="netherlands">
                                <span class="ospite-team">Olanda</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Austria</span>
                                <img class="flag" src="{{ asset('images/flags/austria.png') }}" alt="austria">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-austria"></label>
                                    <input type="number" name="austria" id="goal-austria" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-france"></label>
                                    <input type="number" name="france" id="goal-france" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/france.png') }}" alt="france">
                                <span class="ospite-team">Francia</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Romania</span>
                                <img class="flag" src="{{ asset('images/flags/romania.png') }}" alt="romania">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-romania"></label>
                                    <input type="number" name="romania" id="goal-romania" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-ukraine"></label>
                                    <input type="number" name="ukraine" id="goal-ukraine" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/ukraine.png') }}" alt="ukraine">
                                <span class="ospite-team">Ucraina</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Belgio</span>
                                <img class="flag" src="{{ asset('images/flags/belgium.png') }}" alt="belgium">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-belgium"></label>
                                    <input type="number" name="belgium" id="goal-belgium" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-slovakia"></label>
                                    <input type="number" name="slovakia" id="goal-slovakia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/slovakia.png') }}" alt="slovakia">
                                <span class="ospite-team">Slovacchia</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Turchia</span>
                                <img class="flag" src="{{ asset('images/flags/turkey.png') }}" alt="turkey">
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
                                <span class="ospite-team">Georgia</span>
                            </div>
                        </li>

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Portogallo</span>
                                <img class="flag" src="{{ asset('images/flags/portugal.png') }}" alt="portugal">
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
                                <img class="flag" src="{{ asset('images/flags/czech_republic.png') }}" alt="czech_republic">
                                <span class="ospite-team">Rep. Ceca</span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="prediction-name m-4">
                    <div>
                        <label for="prediction_name">Prediction name</label>
                        <input type="text" name="prediction_name" id="prediction_name" placeholder="name...">
                    </div>
                    @error('prediction_name')
                        <p class="text-red-700">{{ $message }}</p>
                    @enderror

                    <div class="btn-wrapper mt-4">
                        <button type="submit" class="btn btn-submit">Save</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection