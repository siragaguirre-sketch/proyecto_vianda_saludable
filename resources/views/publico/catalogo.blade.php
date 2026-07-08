@extends('publico.layouts.publico')
@section('titulo', 'Catálogo')

@section('contenido')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">Nuestros Menús</h1>
    <p class="text-gray-500 mb-8">Explorá nuestros menús semanales y descubrí lo que preparamos para vos</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($menus as $menu)
        <a href="{{ route('publico.menu', $menu) }}" class="bg-white rounded-xl shadow-md overflow-hidden border border-gray-100 hover:shadow-lg transition group">
            <div class="h-40 bg-gradient-to-br from-green-300 to-green-600 flex items-center justify-center group-hover:from-green-400 group-hover:to-green-700 transition-all">
                <svg class="w-16 h-16 text-white/70" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            </div>
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-900 group-hover:text-green-700">{{ $menu->nombre }}</h3>
                @if ($menu->descripcion)
                    <p class="text-sm text-gray-500 mt-1">{{ $menu->descripcion }}</p>
                @endif
                <div class="flex items-center justify-between mt-4">
                    <div class="flex items-center gap-2 text-sm text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ $menu->viandas_count }} viandas</span>
                    </div>
                    <span class="text-sm font-medium text-green-600 group-hover:text-green-700">Ver menú →</span>
                </div>
            </div>
        </a>
        @empty
        <div class="col-span-3 text-center py-20">
            <p class="text-gray-500 text-lg">No hay menús disponibles en este momento.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $menus->links() }}
    </div>
</div>
@endsection
