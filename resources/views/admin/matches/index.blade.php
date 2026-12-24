@extends('layout.app')

@section('page_title', 'Partite · Admin')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('admin.index') }}" class="-my-2 inline-flex min-h-11 items-center gap-1 text-base font-semibold text-pitch">&larr; Admin</a>
        <header class="mb-6 mt-2">
            <h1 class="text-2xl font-bold text-navy sm:text-3xl">Partite</h1>
            @if ($tournament)
                <p class="text-base text-slate-600">{{ $tournament->name }} {{ $tournament->edition }} · Orari in ora italiana</p>
            @endif
        </header>

        @if ($tabs->isEmpty())
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">Nessuna partita in programma.</p>
            </div>
        @else
            @include('admin.partials.qualifiers-alert', ['status' => $qualifiersStatus])

            @if ($missing > 0)
                <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="status">
                    <p class="font-bold text-navy">{{ $missing === 1 ? '1 risultato da inserire' : "$missing risultati da inserire" }}</p>
                    <p class="text-base text-slate-700">Sono le partite già iniziate. Il numero giallo dice dove.</p>
                </div>
            @endif

            <div data-group-slider class="mb-8">
                <nav class="mb-4 grid grid-cols-4 gap-2" aria-label="Gironi e turni">
                    @foreach ($tabs as $tab)
                        <a href="#{{ $tab['id'] }}" data-slide-to="{{ $loop->index }}"
                           aria-label="{{ $tab['title'] }}{{ $tab['missing'] ? ', '.$tab['missing'].' da inserire' : '' }}"
                           class="relative flex h-14 items-center justify-center rounded-lg bg-pitch text-base font-bold text-white shadow-sm transition hover:brightness-110 aria-[current=true]:bg-navy aria-[current=true]:text-gold aria-[current=true]:ring-2 aria-[current=true]:ring-gold">
                            <span class="{{ strlen($tab['label']) === 1 ? 'text-2xl' : '' }}">{{ $tab['label'] }}</span>
                            @if ($tab['missing'])
                                <span class="absolute right-1 top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-gold px-1 text-sm font-bold text-navy">{{ $tab['missing'] }}</span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div data-slider-track class="flex snap-x snap-mandatory items-start overflow-x-auto overscroll-x-contain">
                    @foreach ($tabs as $tab)
                        <section id="{{ $tab['id'] }}" class="w-full shrink-0 snap-start scroll-mt-20 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <h2 class="bg-navy px-4 py-3 text-lg font-bold text-white">{{ $tab['title'] }}</h2>
                            @if (session('match_saved.tab') === $tab['id'])
                                <p class="border-b border-slate-100 bg-pitch/10 px-4 py-3 text-base font-semibold text-pitch" role="status">✓ {{ session('match_saved.message') }}</p>
                                {{-- La pagina si riapre qui: l'avviso in cima resterebbe fuori schermo. --}}
                                @if (in_array($qualifiersStatus, [App\Enums\QualifiersStatus::Ready, App\Enums\QualifiersStatus::Changed], true))
                                    <p class="border-b border-slate-100 bg-gold/10 px-4 py-2 text-base text-navy" role="status" data-qualifiers-after-save>
                                        {{ $qualifiersStatus === App\Enums\QualifiersStatus::Ready ? 'Gironi completi: conferma gli ottavi.' : '⚠️ I gironi sono cambiati: ricontrolla gli ottavi.' }}
                                        <a href="{{ route('admin.qualifiers.show') }}" class="inline-flex min-h-11 items-center font-bold text-pitch underline">Vai agli ottavi</a>
                                    </p>
                                @endif
                            @endif
                            <ul class="divide-y divide-slate-200">
                                @foreach ($tab['matches'] as $match)
                                    @include('admin.matches.partials.row')
                                @endforeach
                            </ul>
                        </section>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
