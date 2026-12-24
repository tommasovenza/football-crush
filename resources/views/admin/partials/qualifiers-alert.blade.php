{{-- Ottavi da confermare o da ricontrollare. $status: QualifiersStatus. --}}
@use('App\Enums\QualifiersStatus')
@if ($status === QualifiersStatus::Ready || $status === QualifiersStatus::Changed)
    <div class="mb-6 rounded-xl border-l-4 border-gold bg-gold/10 p-4" role="alert" data-qualifiers-alert="{{ $status->value }}">
        @if ($status === QualifiersStatus::Ready)
            <p class="font-bold text-navy">Gironi completi: conferma le squadre degli ottavi</p>
        @else
            <p class="font-bold text-navy">⚠️ I gironi sono cambiati: ricontrolla gli ottavi</p>
            <p class="text-base text-slate-700">Le squadre confermate non sono state toccate.</p>
        @endif
        <a href="{{ route('admin.qualifiers.show') }}" class="mt-1 inline-flex min-h-11 items-center font-bold text-pitch underline">Vai agli ottavi &rarr;</a>
    </div>
@endif
