@extends('layout.app')

@section('page_title')
    Second Match
@endsection

@section('content')
    <div class="form-container">
        <button class="btn btn-random">Risultati Casuali</button>
        
        <div class="form-wrapper">
            <form action="/save-second-round" method="POST" class="form">
                @method('POST')
                @csrf
                
                {{-- 
                    There is no more prediction's name => find a way to save again prediction's name    
                --}}
                
                <h1>Second round</h1>

                <div class="second-match match">
                    <ul class="ul-second-match">
                        {{-- Group A --}}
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
                                    <label for="goal-hungary"></label>
                                    <input type="number" name="hungary" id="goal-hungary" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/ungheria.png') }}" alt="hungary">
                                <span class="guest-team">Ungheria</span>
                            </div>
                        </li>
                        @error('germany')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('hungary')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Scozia</span>
                                <img class="flag" src="{{ asset('images/flags/scozia.png') }}" alt="scotland">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-scotland"></label>
                                    <input type="number" name="scotland" id="goal-scotland" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-switzerland"></label>
                                    <input type="number" name="switzerland" id="goal-switzerland" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/svizzera.png') }}" alt="switzerland">
                                <span class="guest-team">Svizzera</span>
                            </div>
                        </li>
                        @error('scotland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('switzerland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- Group B --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Croazia</span>
                                <img class="flag" src="{{ asset('images/flags/croazia.png') }}" alt="croatia">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-croatia"></label>
                                    <input type="number" name="croatia" id="goal-croatia" min="0" max="20">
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
                                <span class="guest-team">Albania</span>
                            </div>
                        </li>
                        @error('croatia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('albania')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Spagna</span>
                                <img class="flag" src="{{ asset('images/flags/spagna.png') }}" alt="spain">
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
                                    <label for="goal-italy"></label>
                                    <input type="number" name="italy" id="goal-italy" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/italia.png') }}" alt="italy">
                                <span class="guest-team">Italia</span>
                            </div>
                        </li>
                        @error('spain')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('italy')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- Group C --}}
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
                                    <label for="goal-serbia"></label>
                                    <input type="number" name="serbia" id="goal-serbia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/serbia.png') }}" alt="serbia">
                                <span class="guest-team">Serbia</span>
                            </div>
                        </li>
                        @error('slovenia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('serbia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Danimarca</span>
                                <img class="flag" src="{{ asset('images/flags/danimarca.png') }}" alt="danimarca">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-denmark"></label>
                                    <input type="number" name="denmark" id="goal-denmark" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-england"></label>
                                    <input type="number" name="england" id="goal-england" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/inghilterra.png') }}" alt="england">
                                <span class="guest-team">Inghilterra</span>
                            </div>
                        </li>
                        @error('denmark')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('england')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- Group D --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Polonia</span>
                                <img class="flag" src="{{ asset('images/flags/polonia.png') }}" alt="poland">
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
                                    <label for="goal-austria"></label>
                                    <input type="number" name="austria" id="goal-austria" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/austria.png') }}" alt="austria">
                                <span class="guest-team">Olanda</span>
                            </div>
                        </li>
                        @error('poland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('austria')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Olanda</span>
                                <img class="flag" src="{{ asset('images/flags/olanda.png') }}" alt="netherlands">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-netherlands"></label>
                                    <input type="number" name="netherlands" id="goal-netherlands" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-france"></label>
                                    <input type="number" name="france" id="goal-france" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/francia.png') }}" alt="france">
                                <span class="guest-team">Francia</span>
                            </div>
                        </li>
                        @error('netherlands')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('france')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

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
                                    <label for="goal-ukraine"></label>
                                    <input type="number" name="ukraine" id="goal-ukraine" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/ucraina.png') }}" alt="ukraine">
                                <span class="guest-team">Ucraina</span>
                            </div>
                        </li>
                        @error('slovakia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('ukraine')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Belgio</span>
                                <img class="flag" src="{{ asset('images/flags/belgio.png') }}" alt="belgium">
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
                                    <label for="goal-romania"></label>
                                    <input type="number" name="romania" id="goal-romania" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/romania.png') }}" alt="romania">
                                <span class="guest-team">Slovacchia</span>
                            </div>
                        </li>
                        @error('belgium')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('romania')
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
                                    <label for="goal-czech"></label>
                                    <input type="number" name="czech" id="goal-czech" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/rep. ceca.png') }}" alt="czech">
                                <span class="guest-team">Rep. Ceca</span>
                            </div>
                        </li>
                        @error('georgia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('czech')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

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
                                    <label for="goal-portugal"></label>
                                    <input type="number" name="portugal" id="goal-portugal" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/portogallo.png') }}" alt="portugal">
                                <span class="guest-team">Portogallo</span>
                            </div>
                        </li>
                        @error('turkey')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('portugal')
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