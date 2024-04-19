@extends('layout.app')

@section('page_title')
    24 June - Insert Real Result Match
@endsection

@section('content')
    <div class="form-container">
        <div class="form-wrapper">
            <form action="/save-15-june-result" method="POST" class="form">
                @method('POST')
                @csrf
                   
                <h1>24 June Matches</h1>

                <div class="first-match match">
                    <ul class="ul-first-match">
                        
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