@extends('publico.layouts.publico')
@section('titulo', $menu->nombre)

@section('contenido')
<div class="bg-gradient-to-br from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-12">
        <a href="{{ route('publico.catalogo') }}" class="inline-flex items-center gap-1 text-green-200 hover:text-white text-sm mb-4">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Volver al catálogo
        </a>
        <h1 class="text-3xl md:text-4xl font-bold mb-2">{{ $menu->nombre }}</h1>
        @if ($menu->descripcion)
            <p class="text-green-100 text-lg">{{ $menu->descripcion }}</p>
        @endif
        @if ($menu->fecha_inicio)
            <p class="text-green-200 text-sm mt-2">Del {{ $menu->fecha_inicio->format('d/m/Y') }} al {{ $menu->fecha_fin?->format('d/m/Y') ?? 'indefinido' }}</p>
        @endif
    </div>
</div>

<div class="max-w-5xl mx-auto px-4 py-12">
    @forelse ($agrupado as $dia => $items)
        <div class="mb-8">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <h2 class="text-xl font-bold text-gray-900">{{ $dia }}</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($items as $mv)
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden flex">
                        <div class="w-2 bg-gradient-to-b from-green-400 to-green-600"></div>
                        <div class="p-4 flex-1">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h3 class="font-semibold text-gray-900">{{ $mv->vianda->nombre }}</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $mv->tipo_comida }}</p>
                                </div>
                                <span class="text-sm font-bold text-green-700">${{ number_format($mv->vianda->precio_unitario, 2) }}</span>
                            </div>
                            @if ($mv->vianda->descripcion)
                                <p class="text-sm text-gray-500 mt-2">{{ $mv->vianda->descripcion }}</p>
                            @endif
                            <div class="flex items-center gap-3 mt-3">
                                @if ($mv->vianda->calorias)
                                    <span class="text-xs text-gray-400">{{ $mv->vianda->calorias }} kcal</span>
                                @endif
                                @foreach ($mv->vianda->tagsNutricionales as $tag)
                                    <span class="text-xs px-2 py-0.5 bg-green-50 text-green-700 rounded-full">{{ $tag->nombre }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <div class="text-center py-16">
            <svg class="w-16 h-16 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            <p class="text-gray-500 mt-4">Este menú no tiene viandas asignadas todavía.</p>
            <a href="{{ route('publico.catalogo') }}" class="inline-block mt-4 text-sm text-green-600 hover:text-green-700 font-medium">Ver otros menús</a>
        </div>
    @endforelse

    <div class="mt-10 text-center">
        <a href="{{ route('publico.registro') }}" class="px-8 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 shadow-sm">
            Quiero contratar este plan
        </a>
    </div>
</div>
@endsection
