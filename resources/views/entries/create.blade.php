@extends('layout.app')

@section('page_title', 'Crea pronostico')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-lg">
        <header class="mb-6">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">Crea pronostico</h1>
            <p class="mt-2 text-base text-slate-600">
                Puoi compilare al massimo {{ $max }} pronostici per torneo.
                Poi inserirai i risultati partita per partita.
            </p>
        </header>

        @if ($tournaments->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-5 text-slate-700">
                Al momento non ci sono tornei aperti ai pronostici.
            </div>
        @else
            <form method="POST" action="{{ route('entries.store') }}"
                  class="space-y-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:p-6">
                @csrf

                {{-- Torneo --}}
                <div>
                    <label for="tournament_id" class="mb-2 block font-semibold text-navy">Torneo</label>
                    <select id="tournament_id" name="tournament_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                        @foreach ($tournaments as $tournament)
                            @php($used = $counts[$tournament->id] ?? 0)
                            <option value="{{ $tournament->id }}"
                                    @selected(old('tournament_id', $tournaments->first()->id) == $tournament->id)
                                    @disabled($used >= $max)>
                                {{ $tournament->name }} {{ $tournament->edition }}
                            </option>
                        @endforeach
                    </select>
                    @foreach ($tournaments as $tournament)
                        <p class="mt-2 text-base text-slate-600">
                            {{ $tournaments->count() > 1 ? $tournament->name.' '.$tournament->edition.': hai' : 'Hai' }} {{ $counts[$tournament->id] ?? 0 }}/{{ $max }} pronostici.
                        </p>
                    @endforeach
                    @error('tournament_id')
                        <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Nickname --}}
                <div>
                    <label for="name" class="mb-2 block font-semibold text-navy">Nickname del pronostico</label>
                    <input id="name" name="name" type="text" required maxlength="40"
                           value="{{ old('name') }}" autocomplete="off"
                           placeholder="Es. Il Mago del 2-1"
                           class="w-full rounded-lg border border-slate-300 px-3 py-3 text-base focus:border-navy focus:outline-none focus:ring-2 focus:ring-gold">
                    <p class="mt-1 text-sm text-slate-500">Massimo 40 caratteri, unico nel torneo. Lo vedranno tutti in classifica.</p>
                    @error('name')
                        <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Scopo --}}
                <fieldset>
                    <legend class="mb-2 font-semibold text-navy">Scopo</legend>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="win" class="peer sr-only"
                                   @checked(old('type', 'win') === 'win')>
                            <span class="block h-full rounded-xl border-2 border-slate-200 p-4 transition peer-checked:border-pitch peer-checked:bg-pitch/10 peer-focus-visible:ring-2 peer-focus-visible:ring-gold">
                                <span class="block text-lg font-bold text-pitch">Per vincere</span>
                                <span class="mt-1 block text-base text-slate-600">Classifica principale: vince chi fa più punti.</span>
                            </span>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="type" value="lose" class="peer sr-only"
                                   @checked(old('type') === 'lose')>
                            <span class="block h-full rounded-xl border-2 border-slate-200 p-4 transition peer-checked:border-navy peer-checked:bg-navy peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-gold">
                                <span class="block text-lg font-bold">Per perdere</span>
                                <span class="mt-1 block text-base opacity-80">Maglia nera: vince chi fa meno punti.</span>
                            </span>
                        </label>
                    </div>
                    @error('type')
                        <p class="mt-2 text-base text-red-600">{{ $message }}</p>
                    @enderror
                </fieldset>

                <button type="submit"
                        class="w-full rounded-lg bg-gold px-4 py-3 text-base font-bold text-navy shadow-sm transition hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-navy focus:ring-offset-2">
                    Crea pronostico
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
