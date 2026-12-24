@extends('layout.app')

@section('page_title', 'Registrati · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-lg">
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">Registrati</h1>
            <p class="mt-2 text-base text-slate-600">Crea un account per compilare i tuoi pronostici.</p>
        </header>

        <form method="POST" action="/store-user"
              class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf
            <div>
                <label for="name" class="mb-2 block font-semibold text-navy">Nome</label>
                <input id="name" name="name" type="text" required autocomplete="name" value="{{ old('name') }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                @error('name')
                    <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="mb-2 block font-semibold text-navy">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                @error('email')
                    <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block font-semibold text-navy">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" minlength="6" placeholder="Almeno 6 caratteri"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                @error('password')
                    <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="mb-2 block font-semibold text-navy">Conferma password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                @error('password_confirmation')
                    <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-gold px-4 py-3 text-base font-bold text-navy shadow-sm transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
                Registrati
            </button>
            <p class="text-base text-slate-600">
                Prima di registrarti leggi
                <a href="{{ route('privacy') }}" class="font-bold text-pitch underline">come usiamo i tuoi dati</a>.
            </p>
        </form>

        <div class="mt-4 text-center text-base text-slate-600">
            <p>Hai già un account? <a href="{{ route('login') }}" class="inline-flex min-h-11 items-center font-bold text-pitch underline">Accedi</a></p>
        </div>
    </div>
</div>
@endsection
