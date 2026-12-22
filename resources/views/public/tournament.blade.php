@extends('layout.app')

@section('page_title', ($tournament ? $tournament->name.' '.$tournament->edition : 'Torneo').' · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        @if (! $tournament)
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                <p class="text-lg font-bold text-navy">Nessun torneo in programma.</p>
            </div>
        @else
            <header class="mb-6">
                <p class="text-sm font-semibold uppercase tracking-wide text-pitch">Il torneo</p>
                <h1 class="text-3xl font-bold text-navy sm:text-4xl">{{ $tournament->name }} {{ $tournament->edition }}</h1>
                <p class="mt-1 text-sm text-slate-600">Orari in ora italiana. <a href="{{ route('rules') }}" class="font-semibold text-pitch underline">Il regolamento</a></p>
            </header>

            @if ($knockout->isNotEmpty())
                <p class="mb-4 text-right text-sm"><a href="#fase-finale" class="font-semibold text-pitch underline">Vai alla fase finale &darr;</a></p>
            @endif

            @if ($groups->isNotEmpty())
            <div data-group-slider class="mb-8">
                @include('partials.group-slider.buttons')
                <div data-slider-track class="flex snap-x snap-mandatory items-start overflow-x-auto overscroll-x-contain">
                @foreach ($groups as $group)
                <section id="girone-{{ $group->name }}" class="w-full shrink-0 snap-start overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                    <h2 class="bg-navy px-4 py-3 text-lg font-bold text-white">Girone <span class="text-gold">{{ $group->name }}</span></h2>
                    @include('partials.group-slider.arrows', ['index' => $loop->index])

                    @if ($group->teams->isNotEmpty())
                        <ul class="flex flex-wrap gap-x-4 gap-y-2 border-b border-slate-100 px-4 py-3">
                            @foreach ($group->teams as $team)
                                <li class="flex items-center gap-2 text-sm font-semibold text-navy">
                                    <span class="fi fi-{{ $team->flag_code }} rounded-sm shadow-sm"></span>{{ $team->name }}
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <ul class="divide-y divide-slate-100">
                        @foreach ($group->matches as $match)
                            @include('public.partials.match')
                        @endforeach
                    </ul>

                    @include('entries.partials.standings', ['rows' => $standings[$group->id], 'tournament' => $tournament, 'title' => 'Classifica'])
                </section>
                @endforeach
                </div>
            </div>
            @else
                <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-white p-8 text-center">
                    <p class="text-lg font-bold text-navy">I gironi non sono ancora pronti.</p>
                </div>
            @endif

            @if ($knockout->isNotEmpty())
                <section id="fase-finale" class="mb-8">
                    <h2 class="mb-3 text-2xl font-bold text-navy">Fase finale</h2>
                    @foreach ($knockout as $stage => $matches)
                        <div class="mb-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <h3 class="bg-pitch px-4 py-2 font-bold text-white">{{ \App\Enums\Stage::from($stage)->label() }}</h3>
                            <ul class="divide-y divide-slate-100">
                                @foreach ($matches as $match)
                                    @include('public.partials.match')
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
                </section>
            @endif
        @endif
    </div>
</div>
@endsection
