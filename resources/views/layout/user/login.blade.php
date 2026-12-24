@extends('layout.app')

@section('page_title')
    Accedi · Football Crush
@endsection

@section('content')
<div class="mx-4">
    <div class="bg-gray-50 border border-gray-200 p-10 rounded-sm max-w-lg mx-auto mt-6">
        <header class="text-center">
            <h2 class="text-2xl font-bold uppercase mb-1">
                Accedi
            </h2>
            <p class="mb-4">Entra per compilare i tuoi pronostici</p>
        </header>

        <form method="POST" action="/user/authenticate">
            @csrf
            <div class="mb-6">
                <label for="email" class="inline-block text-lg mb-2"
                    >Email</label
                >
                <input
                    type="email"
                    class="border border-gray-200 rounded-sm p-2 w-full"
                    name="email"
                />
                @error('email')
                    <p class="text-red-500">{{ $message }}</p>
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
                />
            </div>

            <div class="mb-6 flex justify-between items-center">
                <button
                    type="submit"
                    class="bg-blue-600 text-white rounded-sm py-2 px-4 hover:bg-blue-800"
                >
                    Accedi
                </button>

                <div class="forget">
                    <a href="/forget-password" class="text-laravel hover:text-blue-800">Password dimenticata?</a>
                </div>
            </div>

            <div class="mt-8">
                <p>
                    Non hai un account?
                    <a href="/register" class="text-laravel hover:text-blue-800"
                        >Registrati</a
                    >
                </p>
            </div>
        </form>
    </div>
</div>
@endsection