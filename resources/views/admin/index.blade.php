@extends('layout.app')

@section('page_title', 'Admin · Football Crush')

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <header class="mb-6">
            <p class="text-sm font-semibold uppercase tracking-wide text-pitch">Area riservata</p>
            <h1 class="text-3xl font-bold text-navy sm:text-4xl">Admin</h1>
        </header>
        @if ($hasQualifiers)
            @include('admin.partials.qualifiers-alert', ['status' => $qualifiersStatus])
        @endif
        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
            @if ($tournament)
                <p class="text-base text-slate-600">Torneo attivo</p>
                <p class="text-lg font-bold text-navy">{{ $tournament->name }} {{ $tournament->edition }}</p>
            @else
                <p class="font-bold text-navy">Nessun torneo in programma.</p>
            @endif
        </div>
        @if ($tournament)
            <a href="{{ route('admin.matches.index') }}"
               class="mt-4 flex items-center justify-between rounded-xl border-2 border-navy bg-white px-4 py-3 font-bold text-navy hover:bg-navy hover:text-white">
                <span>Partite e risultati</span><span>&rarr;</span>
            </a>
        @endif
        @if ($hasQualifiers)
            <a href="{{ route('admin.qualifiers.show') }}"
               class="mt-4 flex items-center justify-between rounded-xl border-2 border-navy bg-white px-4 py-3 font-bold text-navy hover:bg-navy hover:text-white">
                <span>Squadre degli ottavi</span><span>&rarr;</span>
            </a>
        @endif
    </div>
</div>
@endsection
