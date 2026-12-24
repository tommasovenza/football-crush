@extends('layout.app')

@section('page_title', 'Profilo · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-lg">
        <h1 class="mb-6 text-2xl font-bold text-navy sm:text-3xl">Profilo</h1>

        <dl class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
            @foreach (['Nome' => $user->name, 'Email' => $user->email, 'Pronostici' => $entriesCount] as $label => $value)
                <div>
                    <dt class="text-base text-slate-600">{{ $label }}</dt>
                    <dd class="wrap-anywhere text-lg font-bold text-navy">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>

        <section class="mt-8 rounded-2xl border-2 border-red-200 bg-white p-5 sm:p-6" aria-labelledby="elimina">
            <h2 id="elimina" class="text-xl font-bold text-red-700">Elimina account</h2>

            @if ($isOnlyAdmin)
                <p class="mt-2 text-base text-slate-700" data-only-admin>
                    <strong>Sei l'unico admin</strong>, quindi non puoi eliminare il tuo account: nessuno potrebbe più inserire i risultati.
                    Prima rendi admin un altro utente.
                </p>
            @else
                <p class="mt-2 text-base text-slate-700">
                    Cancelliamo per sempre il tuo account e tutti i tuoi pronostici, che spariscono anche dalla classifica. Non si può annullare.
                </p>
                @error('account')
                    <p class="mt-3 text-base font-semibold text-red-600" role="alert">{{ $message }}</p>
                @enderror

                <form method="POST" action="{{ route('profile.destroy') }}" class="mt-5 space-y-5">
                    @csrf
                    @method('DELETE')
                    <div>
                        <label for="password" class="mb-2 block font-semibold text-navy">La tua password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                        @error('password')
                            <p class="mt-2 text-base text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="flex min-h-11 cursor-pointer items-center gap-3 text-base text-slate-700">
                            <input type="checkbox" name="confirm" value="1" required class="h-6 w-6 shrink-0 accent-red-700">
                            Ho capito, è definitivo.
                        </label>
                        @error('confirm')
                            <p class="mt-2 text-base text-red-600" role="alert">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                            class="w-full rounded-lg bg-red-700 px-4 py-3 text-base font-bold text-white shadow-sm transition hover:bg-red-800 focus:outline-none focus:ring-2 focus:ring-red-700 focus:ring-offset-2">
                        Elimina account
                    </button>
                </form>
            @endif
        </section>
    </div>
</div>
@endsection
