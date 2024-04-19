@extends('layout.app')

@section('page_title')
    14 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-15-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>15 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Ungheria</span>
                                <img class="flag" src="{{ asset('images/flags/ungheria.png') }}" alt="hungary">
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
                                <img class="flag" src="{{ asset('images/flags/svizzera.png') }}" alt="switzerland">
                                <span class="guest-team">Svizzera</span>
                            </div>
                        </li>
                        @error('hungary')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('switzerland')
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
                                    <label for="goal-croatia"></label>
                                    <input type="number" name="croatia" id="goal-croatia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/croazia.png') }}" alt="croatia">
                                <span class="guest-team">Croazia</span>
                            </div>
                        </li>
                        @error('spain')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('croatia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Italia</span>
                                <img class="flag" src="{{ asset('images/flags/italia.png') }}" alt="italy">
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
                                <span class="guest-team">Albania</span>
                            </div>
                        </li>
                        @error('italy')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('albania')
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