@extends('publico.layouts.publico')
@section('titulo', 'Inicio')

@section('contenido')
<div class="relative text-white overflow-hidden">
    <div class="absolute inset-0 bg-cover bg-center scale-110 blur-sm"
         style="background-image: url('https://images.unsplash.com/photo-1498837167922-ddd27525d352?w=1920&q=80');">
    </div>
    <div class="absolute inset-0 bg-gradient-to-br from-green-600/80 to-green-800/80"></div>
    <div class="relative max-w-7xl mx-auto px-4 py-20 text-center">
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

<div class="bg-gradient-to-b from-green-50 to-white py-16">
    <div class="max-w-6xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-3 text-gray-900">Nuestros menús semanales</h2>
        <p class="text-gray-500 text-center mb-10">Descubrí nuestras propuestas saludables</p>
        <livewire:menu-carousel />
        <div class="text-center mt-10">
            <a href="{{ route('publico.catalogo') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-emerald-600 text-white rounded-lg hover:bg-emerald-700 font-medium transition-colors shadow-sm">
                Ver todos los menús
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</div>
@endsection
