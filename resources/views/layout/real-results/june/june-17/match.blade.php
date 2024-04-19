@extends('layout.app')

@section('page_title')
    17 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-17-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>17 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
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
                                <img class="flag" src="{{ asset('images/flags/francia.png') }}" alt="france">
                                <span class="guest-team">Francia</span>
                            </div>
                        </li>
                        @error('austria')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('france')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror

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
                                <img class="flag" src="{{ asset('images/flags/ucraina.png') }}" alt="ukraine">
                                <span class="guest-team">Ucraina</span>
                            </div>
                        </li>
                        @error('romania')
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
                                    <label for="goal-slovakia"></label>
                                    <input type="number" name="slovakia" id="goal-slovakia" min="0" max="20">
                                </div>
                                <img class="flag" src="{{ asset('images/flags/slovacchia.png') }}" alt="slovakia">
                                <span class="guest-team">Slovacchia</span>
                            </div>
                        </li>
                        @error('belgium')
                            <p class="text-red-700">{{ $message }}</p>
                        @enderror
                        @error('slovakia')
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