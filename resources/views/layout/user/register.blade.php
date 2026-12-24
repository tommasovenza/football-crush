@extends('layout.app')

@section('page_title')
    Registrati · Football Crush
@endsection

@section('content')
<div class="bg-gray-50 border border-gray-200 p-10 rounded-sm max-w-lg mx-auto mt-6">
    <header class="text-center">
        <h2 class="text-2xl font-bold uppercase mb-1">
            Registrati
        </h2>
        <p class="mb-4">Crea un account per compilare i tuoi pronostici</p>
    </header>

    <form method="POST" action="/store-user" enctype="multipart/form-data">
        @csrf
        @method('POST')     
        <div class="mb-6">
            <label for="name" class="inline-block text-lg mb-2">
                Nome
            </label>
            <input
                type="text"
                class="border border-gray-200 rounded-sm p-2 w-full"
                name="name"
                value="{{ old('name') }}"
            />
            @error('name')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label for="email" class="inline-block text-lg mb-2"
                >Email</label
            >
            <input
                type="email"
                class="border border-gray-200 rounded-sm p-2 w-full"
                name="email"
                value="{{ old('email') }}"
            />
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label
                for="password"
                class="inline-block text-lg mb-2"
            >
                Password
            </label>
            <input
                type="password"
                class="border border-gray-200 rounded-sm p-2 w-full"
                name="password"
                value="{{ old('password') }}"
            />
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <label
                for="password_confirmation"
                class="inline-block text-lg mb-2"
            >
                Conferma password
            </label>
            <input
                type="password"
                class="border border-gray-200 rounded-sm p-2 w-full"
                name="password_confirmation"
                value="{{ old('password_confirmation') }}"
            />
            @error('password_confirmation')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div class="mb-6">
            <button
                type="submit"
                class="bg-blue-600 text-white rounded-sm py-2 px-4 hover:bg-blue-800"
            >
                Registrati
            </button>
        </div>

        <div class="mt-8">
            <p>
                Hai già un account?
                <a href="/login" class="text-laravel"
                    >Accedi</a
                >
            </p>
        </div>
    </form>
</div>
@endsection