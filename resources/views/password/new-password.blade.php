@extends('layout.home')

@section('page_title')
    Nuova password · Football Crush
@endsection

@section('content')
<div class="mx-4">
    <div class="bg-gray-50 border border-blue-950 p-10 rounded-sm max-w-xl mx-auto mt-24">
        <header class="text-center">
            <h2 class="text-2xl font-bold uppercase mb-1">
                Nuova password
            </h2>
        </header>

        <form method="POST" action="{{ route('reset-password-post') }}" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <input type="text" hidden name="token" value="{{ $token }}">

            {{-- Test errors --}}
            @if ($errors->any())
              <div class="col-12">
                @foreach ($errors->all() as $error)
                    <div class="alert alert-danger">{{ $error }}</div>
                @endforeach
              </div>
            @endif

            @if (session()->has('error'))
              <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            @if (session()->has('success'))
              <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Reset Password --}}
            <div class="mb-4">
              <label for="email-input" class="block text-gray-700 font-medium">Email</label>
              <input 
                id="email-input" 
                type="email" 
                name="email" 
                placeholder="La tua email" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
             {{-- @error('reset-password')
                <p class="text-red-700">{{ $message}}</p>
              @enderror --}}
              <label for="input-password" class="block text-gray-700 font-medium">Nuova password</label>
              <input 
                id="input-password"
                type="password"
                name="password" 
                placeholder="Almeno 6 caratteri" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
              <label for="input-password-confirmation" class="block text-gray-700 font-medium">Conferma password</label>
              <input 
                id="input-password-confirmation"
                type="password" 
                name="password_confirmation" 
                placeholder="Ripeti la nuova password" 
                class="w-full px-4 py-2 border rounded-sm focus:ring focus:ring-blue-300 focus:outline-hidden"
                {{-- value="" --}}
              >
            </div>
                
            <div class="flex items-center justify-between">
              <button type="submit" name="submit" class="bg-blue-500 text-white px-4 py-2 rounded-sm hover:bg-blue-600 focus:outline-hidden">
                Salva la nuova password
              </button>
              <a href="/login" class="text-blue-500 hover:underline">Torna all'accesso</a>
            </div>
        </form>
    </div>
</div>
@endsection
