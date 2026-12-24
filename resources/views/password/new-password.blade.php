@extends('layout.app')

@section('page_title', 'Nuova password · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-lg">
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">Nuova password</h1>
            <p class="mt-2 text-base text-slate-600">Scegli la password con cui accederai da ora in poi.</p>
        </header>

        <form method="POST" action="{{ route('reset-password-post') }}"
              class="space-y-5 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            @foreach (['error' => 'text-red-600', 'success' => 'text-pitch'] as $key => $color)
                @if (session()->has($key))
                    <p class="text-base font-semibold {{ $color }}" role="status">{{ session($key) }}</p>
                @endif
            @endforeach
            <div>
                <label for="email" class="mb-2 block font-semibold text-navy">Email</label>
                <input id="email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}"
                       class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                @error('email')
                    <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="mb-2 block font-semibold text-navy">Nuova password</label>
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
                Salva la nuova password
            </button>
        </form>

        <div class="mt-4 text-center text-base text-slate-600">
            <p><a href="{{ route('login') }}" class="inline-flex min-h-11 items-center font-bold text-pitch underline">Torna all'accesso</a></p>
        </div>
    </div>
</div>
@endsection
