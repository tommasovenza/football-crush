@extends('layout.app')

@section('page_title')
    24 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-24-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>24 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        <li>
                            <div class="team">
                                <span class="home-team">Albania</span>
                                <img class="flag" src="{{ asset('images/flags/albania.png') }}" alt="albania">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-albania"></label>
                                    <input type="number" name="albania" id="goal-albania" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-spain"></label>
                                    <input type="number" name="spain" id="goal-spain" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/spagna.png') }}" alt="spain">
                                <span class="guest-team">Spagna</span>
                            </div>
                        </li>
                        @error('albania')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('spain')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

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
                                    <label for="goal-italy"></label>
                                    <input type="number" name="italy" id="goal-italy" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/italia.png') }}" alt="italy">
                                <span class="guest-team">Italia</span>
                            </div>
                        </li>
                        @error('croatia')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('italy')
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