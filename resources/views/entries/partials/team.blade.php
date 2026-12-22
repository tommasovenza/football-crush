{{-- Una squadra della partita: bandiera e nome, oppure il segnaposto del sorteggio. --}}
<div class="flex min-w-0 flex-1 items-center gap-2 {{ $align === 'right' ? 'flex-row-reverse text-right' : '' }}">
    @if ($team)
        <span class="fi fi-{{ $team->flag_code }} shrink-0 rounded-sm shadow-sm" style="font-size: 1.4rem"></span>
        <span class="truncate font-semibold text-navy">{{ $team->name }}</span>
    @else
        <span class="inline-block h-[1.05rem] w-[1.4rem] shrink-0 rounded-sm bg-slate-200"></span>
        <span class="truncate font-semibold text-slate-400">{{ $source }}</span>
    @endif
</div>
