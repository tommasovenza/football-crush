@extends('layout.app')

@section('page_title')
    21 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-21-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>21 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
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
                                <span class="guest-team">Austria</span>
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