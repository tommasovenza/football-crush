@extends('layout.app')

@section('page_title')
    19 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-15-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>19 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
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