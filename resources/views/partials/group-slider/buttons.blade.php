{{-- Pulsantoni verdi con le lettere dei gironi, in cima allo slider. Senza JS sono link alle ancore. --}}
<nav class="mb-4 grid grid-cols-4 gap-2 sm:grid-cols-6" aria-label="Gironi">
    @foreach ($groups as $group)
        <a href="#girone-{{ $group->name }}" data-slide-to="{{ $loop->index }}"
           class="flex h-14 items-center justify-center rounded-lg bg-pitch text-2xl font-bold text-white shadow-sm transition hover:brightness-110 aria-[current=true]:bg-navy aria-[current=true]:text-gold aria-[current=true]:ring-2 aria-[current=true]:ring-gold">
            {{ $group->name }}
        </a>
    @endforeach
</nav>
