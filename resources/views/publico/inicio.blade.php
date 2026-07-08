@extends('publico.layouts.publico')
@section('titulo', 'Inicio')

@section('contenido')
<div class="bg-gradient-to-br from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Comida saludable, entregada en tu puerta</h1>
        <p class="text-lg text-green-100 mb-8 max-w-2xl mx-auto">Menús preparados con ingredientes frescos y naturales. Elegí tu plan, seleccioná tu menú semanal y recibí todo en tu casa.</p>
        <div class="flex gap-4 justify-center">
            <a href="{{ route('publico.catalogo') }}" class="px-6 py-3 bg-white text-green-700 rounded-lg font-semibold hover:bg-green-50">Ver catálogo</a>
            <a href="{{ route('publico.registro') }}" class="px-6 py-3 border-2 border-white text-white rounded-lg font-semibold hover:bg-white hover:text-green-700">Quiero contratar</a>
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <h2 class="text-3xl font-bold text-center mb-3">Planes de suscripción</h2>
    <p class="text-gray-500 text-center mb-10">Elegí el plan que mejor se adapte a vos</p>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @forelse ($planes as $plan)
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <h3 class="text-xl font-bold text-green-700 mb-2">{{ $plan->nombre }}</h3>
            <p class="text-3xl font-bold mb-4">${{ number_format($plan->precio, 2) }}<span class="text-sm font-normal text-gray-500">/mes</span></p>
            <ul class="space-y-2 text-sm text-gray-600 mb-6">
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    {{ $plan->cantidad_viandas }} viandas por semana
                </li>
                <li class="flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    Cada {{ $plan->frecuencia_dias }} días
                </li>
            </ul>
            <a href="{{ route('publico.registro', ['plan_id' => $plan->id]) }}" class="block w-full text-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">Elegir plan</a>
        </div>
        @empty
        <p class="col-span-3 text-center text-gray-500">Pronto tendremos planes disponibles.</p>
        @endforelse
    </div>
</div>

<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-3">Nuestros menús semanales</h2>
        <p class="text-gray-500 text-center mb-10">Planes de comidas variados para cada semana</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($menus as $menu)
            <a href="{{ route('publico.menu', $menu) }}" class="bg-green-50 rounded-xl overflow-hidden shadow-sm hover:shadow-md transition group">
                <div class="h-32 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center group-hover:from-green-500 group-hover:to-green-700 transition-all">
                    <svg class="w-12 h-12 text-white/80" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg text-gray-900 group-hover:text-green-700">{{ $menu->nombre }}</h3>
                    @if ($menu->descripcion)
                        <p class="text-sm text-gray-500 mt-1">{{ Str::limit($menu->descripcion, 60) }}</p>
                    @endif
                    <div class="flex items-center gap-2 mt-3 text-sm text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        <span>{{ $menu->viandas_count }} viandas</span>
                    </div>
                </div>
            </a>
            @empty
            <p class="col-span-4 text-center text-gray-500">No hay menús disponibles aún.</p>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('publico.catalogo') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">Ver todos los menús</a>
        </div>
    </div>
</div>
@endsection
