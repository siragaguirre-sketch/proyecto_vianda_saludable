<div class="relative max-w-sm mx-auto">
    @if ($menus->count())
        <div class="overflow-hidden rounded-xl">
            <div class="flex transition-transform duration-300 ease-out"
                 style="transform: translateX(-{{ $currentIndex * 100 }}%)">
                @foreach ($menus as $menu)
                    <div class="w-full shrink-0">
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                            <a href="{{ route('publico.menu', $menu) }}" class="block w-full h-20 overflow-hidden bg-gray-50">
                                @if ($menu->imagen)
                                    <img src="{{ str_starts_with($menu->imagen, 'http') ? $menu->imagen : asset('storage/' . $menu->imagen) }}"
                                         alt="{{ $menu->nombre }}"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-gradient-to-br from-green-300 to-emerald-500 flex items-center justify-center">
                                        <span class="text-white/50 text-xl font-bold">{{ $menu->nombre[0] }}</span>
                                    </div>
                                @endif
                            </a>
                            <div class="p-4">
                                <a href="{{ route('publico.menu', $menu) }}">
                                    <h3 class="text-base font-bold text-gray-900 truncate hover:text-emerald-600">{{ $menu->nombre }}</h3>
                                </a>
                                @if ($menu->descripcion)
                                    <p class="text-sm text-gray-500 mt-1 line-clamp-2">{{ $menu->descripcion }}</p>
                                @endif
                                <div class="flex items-center justify-between mt-3">
                                    <span class="text-sm text-gray-400 flex items-center gap-1.5">
                                        <svg class="w-4 h-4 text-emerald-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                        <span>{{ $menu->viandas_count }} viandas</span>
                                    </span>
                                    <a href="{{ route('publico.menu', $menu) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700 shrink-0 ml-4">Ver detalles →</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <button type="button" wire:click="prev" class="absolute left-0 top-10 -translate-y-1/2 z-10 -ml-3 p-1.5 rounded-full bg-white shadow-md text-gray-500 hover:text-emerald-600 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </button>
        <button type="button" wire:click="next" class="absolute right-0 top-10 -translate-y-1/2 z-10 -mr-3 p-1.5 rounded-full bg-white shadow-md text-gray-500 hover:text-emerald-600 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </button>

        <div class="flex justify-center gap-1.5 mt-4">
            @foreach ($menus as $index => $menu)
                <button type="button" wire:click="goTo({{ $index }})"
                    class="w-2 h-2 rounded-full transition-all duration-300 {{ $index === $currentIndex ? 'bg-emerald-500 w-5' : 'bg-gray-300 hover:bg-gray-400' }}">
                </button>
            @endforeach
        </div>

        <div wire:poll.2s="next" class="hidden"></div>
    @else
        <div class="text-center py-12 bg-gray-50 rounded-xl">
            <svg class="w-10 h-10 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            <p class="text-gray-500 mt-2 text-sm">No hay menús disponibles aún.</p>
        </div>
    @endif
</div>
