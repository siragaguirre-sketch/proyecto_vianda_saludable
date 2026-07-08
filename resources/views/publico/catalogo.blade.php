@extends('publico.layouts.publico')
@section('titulo', 'Catálogo')

@section('contenido')
<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">Nuestros Menús</h1>
    <p class="text-gray-500 mb-8">Explorá nuestros menús semanales y descubrí lo que preparamos para vos</p>

    @if ($menus->count())
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($menus as $menu)
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                    <a href="{{ route('publico.menu', $menu) }}" class="block aspect-[4/3] overflow-hidden">
                        @if ($menu->imagen)
                            <img src="{{ str_starts_with($menu->imagen, 'http') ? $menu->imagen : asset('storage/' . $menu->imagen) }}"
                                 alt="{{ $menu->nombre }}"
                                 class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-green-300 to-emerald-500 flex items-center justify-center">
                                <span class="text-white/50 text-6xl font-bold">{{ $menu->nombre[0] }}</span>
                            </div>
                        @endif
                    </a>
                    <div class="p-5 flex flex-col flex-1">
                        <a href="{{ route('publico.menu', $menu) }}" class="group">
                            <h3 class="text-lg font-bold text-gray-900 group-hover:text-emerald-600 transition-colors">{{ $menu->nombre }}</h3>
                        </a>
                        @if ($menu->descripcion)
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2 flex-1">{{ $menu->descripcion }}</p>
                        @else
                            <div class="flex-1"></div>
                        @endif
                        <div class="flex items-center justify-between mt-4 pt-3 border-t border-gray-100">
                            <span class="text-sm text-gray-400 flex items-center gap-1">
                                <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                {{ $menu->viandas_count }} viandas
                            </span>
                            @if ($menu->fecha_inicio)
                                <span class="text-[11px] font-medium px-2 py-0.5 bg-green-50 text-green-700 rounded-full">Vigente</span>
                            @endif
                        </div>
                        <a href="{{ route('publico.menu', $menu) }}"
                           class="mt-3 block w-full text-center px-4 py-2 bg-emerald-50 text-emerald-700 rounded-lg text-sm font-semibold hover:bg-emerald-100 transition-colors">
                            Ver detalles
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8">
            {{ $menus->links() }}
        </div>
    @else
        <div class="text-center py-20">
            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            <p class="text-gray-500 mt-4">No hay menús disponibles en este momento.</p>
        </div>
    @endif
</div>
@endsection
