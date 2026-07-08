<span wire:poll.10s="actualizar" class="inline-flex items-center gap-1.5">
    <span>Solicitudes</span>
    @if ($pendientes > 0)
        <span class="inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold text-white bg-red-500 rounded-full animate-pulse-badge shadow">
            {{ $pendientes }}
        </span>
    @endif
</span>
