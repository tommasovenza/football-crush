@extends('layout.app')

@section('page_title', 'Gironi · '.$entry->name)

@section('content')
<div class="px-4 py-6 sm:py-10">
    <div class="mx-auto w-full max-w-2xl">
        <a href="{{ route('entries.index') }}" class="text-sm font-semibold text-pitch">&larr; I miei pronostici</a>
        <h1 class="mt-2 text-2xl font-bold text-navy sm:text-3xl">{{ $entry->name }}</h1>
        <p class="text-sm text-slate-600">{{ $entry->tournament->name }} {{ $entry->tournament->edition }} · Fase a gironi</p>
    </div>
</div>
@endsection
