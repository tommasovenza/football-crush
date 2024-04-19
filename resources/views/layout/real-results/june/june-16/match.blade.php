@extends('layout.app')

@section('page_title')
    16 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-16-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>16 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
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
                                    <label for="goal-denmark"></label>
                                    <input type="number" name="denmark" id="goal-denmark" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/danimarca.png') }}" alt="denmark">
                                <span class="guest-team">Danimarca</span>
                            </div>
                        </li>
                        @error('slovenia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('denmark')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Serbia</span>
                                <img class="flag" src="{{ asset('images/flags/serbia.png') }}" alt="serbia">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-serbia"></label>
                                    <input type="number" name="serbia" id="goal-serbia" min="0" max="20">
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
                        @error('serbia')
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
                                    <label for="goal-netherlands"></label>
                                    <input type="number" name="netherlands" id="goal-netherlands" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/olanda.png') }}" alt="netherlands">
                                <span class="guest-team">Olanda</span>
                            </div>
                        </li>
                        @error('poland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('netherlands')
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