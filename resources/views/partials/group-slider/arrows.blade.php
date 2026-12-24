{{-- "‹ Girone A" e "Girone C ›" in cima a ogni girone dello slider. --}}
@php($prev = $groups[$index - 1] ?? null)
@php($next = $groups[$index + 1] ?? null)
<div class="flex items-center justify-between bg-slate-50 px-4 text-base font-semibold">
    @if ($prev)
        <a href="#girone-{{ $prev->name }}" data-slide-to="{{ $index - 1 }}" class="py-3 text-pitch hover:underline">&lsaquo; Girone {{ $prev->name }}</a>
    @else
        <span></span>
    @endif
    @if ($next)
        <a href="#girone-{{ $next->name }}" data-slide-to="{{ $index + 1 }}" class="py-3 text-pitch hover:underline">Girone {{ $next->name }} &rsaquo;</a>
    @endif
</div>
