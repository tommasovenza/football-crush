@extends('layout.app')

@section('page_title')
    25 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-25-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>25 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- Group C --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Inghilterra</span>
                                <img class="flag" src="{{ asset('images/flags/inghilterra.png') }}" alt="england">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-england"></label>
                                    <input type="number" name="england" id="goal-england" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-slovenia"></label>
                                    <input type="number" name="slovenia" id="goal-slovenia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/slovenia.png') }}" alt="slovenia">
                                <span class="guest-team">Slovenia</span>
                            </div>
                        </li>
                        @error('england')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('slovenia')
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
                                    <label for="goal-serbia"></label>
                                    <input type="number" name="serbia" id="goal-serbia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/serbia.png') }}" alt="serbia">
                                <span class="guest-team">Serbia</span>
                            </div>
                        </li>
                        @error('denmark')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('serbia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- Group D --}}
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
                                    <label for="goal-austria"></label>
                                    <input type="number" name="austria" id="goal-austria" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/austria.png') }}" alt="austria">
                                <span class="guest-team">Austria</span>
                            </div>
                        </li>
                        @error('netherlands')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('austria')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Francia</span>
                                <img class="flag" src="{{ asset('images/flags/francia.png') }}" alt="france">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-france"></label>
                                    <input type="number" name="france" id="goal-france" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-poland"></label>
                                    <input type="number" name="poland" id="goal-poland" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/polonia.png') }}" alt="poland">
                                <span class="guest-team">Polonia</span>
                            </div>
                        </li>
                        @error('france')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('poland')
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