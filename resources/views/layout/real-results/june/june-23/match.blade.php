@extends('layout.app')

@section('page_title')
    23 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-23-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>23 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        {{-- Group A --}}
                        {{-- single match --}}
                        <li>
                            <div class="team">
                                <span class="home-team">Svizzera</span>
                                <img class="flag" src="{{ asset('images/flags/svizzera.png') }}" alt="switzerland">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-switzerland"></label>
                                    <input type="number" name="switzerland" id="goal-switzerland" min="0" max="20">
                                </div>
                            </div>
                            vs
                            <div class="team">
                                {{-- input goal --}}
                                <div class="input-goal">
                                    <label for="goal-germany"></label>
                                    <input type="number" name="germany" id="goal-germany" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/germania.png') }}" alt="germany">
                                <span class="guest-team">Germania</span>
                            </div>
                        </li>
                        @error('switzerland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('germany')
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
                                    <label for="goal-hungary"></label>
                                    <input type="number" name="hungary" id="goal-hungary" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/ungheria.png') }}" alt="hungary">
                                <span class="guest-team">Ungheria</span>
                            </div>
                        </li>
                        @error('scotland')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('hungary')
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