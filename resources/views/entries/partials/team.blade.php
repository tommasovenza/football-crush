{{-- Una squadra della partita: bandiera e nome intero, oppure il segnaposto del sorteggio. --}}
<div class="flex min-w-0 flex-1 items-center gap-3">
    @if ($team)
        <span class="fi fi-{{ $team->flag_code }} shrink-0 rounded-sm shadow-sm" style="font-size: 1.4rem"></span>
        <span class="min-w-0 font-semibold leading-tight text-navy">{{ $team->name }}</span>
    @else
        <span class="inline-block h-[1.05rem] w-[1.4rem] shrink-0 rounded-sm bg-slate-200"></span>
        <span class="min-w-0 font-semibold leading-tight text-slate-500">{{ $source }}</span>
    @endif
</div>
