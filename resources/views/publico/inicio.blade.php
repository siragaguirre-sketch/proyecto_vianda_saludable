@extends('publico.layouts.publico')
@section('titulo', 'Inicio')

@section('contenido')
<div class="bg-gradient-to-br from-green-600 to-green-800 text-white">
    <div class="max-w-7xl mx-auto px-4 py-20 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">Comida saludable, entregada en tu puerta</h1>
        <p class="text-lg text-green-100 mb-8 max-w-2xl mx-auto">Viandas preparadas con ingredientes frescos y naturales. Elegí tu plan, personalizá tus comidas y recibí todo en tu casa.</p>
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
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-6 border border-green-100 dark:border-green-900">
            <h3 class="text-xl font-bold text-green-700 dark:text-green-400 mb-2">{{ $plan->nombre }}</h3>
            <p class="text-3xl font-bold mb-4">${{ number_format($plan->precio, 2) }}<span class="text-sm font-normal text-gray-500">/mes</span></p>
            <ul class="space-y-2 text-sm text-gray-600 dark:text-gray-300 mb-6">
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

<div class="bg-white dark:bg-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-3xl font-bold text-center mb-3">Algunas de nuestras viandas</h2>
        <p class="text-gray-500 text-center mb-10">Platos nutritivos preparados con amor</p>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse ($viandas as $vianda)
            <div class="bg-green-50 dark:bg-gray-700 rounded-xl overflow-hidden shadow">
                <div class="h-32 bg-gradient-to-br from-green-400 to-green-600 flex items-center justify-center">
                    <span class="text-4xl">🍱</span>
                </div>
                <div class="p-4">
                    <h3 class="font-semibold text-lg">{{ $vianda->nombre }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">{{ Str::limit($vianda->descripcion, 60) }}</p>
                    <div class="flex flex-wrap gap-1 mb-2">
                        @foreach ($vianda->tagsNutricionales as $tag)
                            <span class="text-xs px-2 py-1 bg-green-200 dark:bg-green-800 text-green-800 dark:text-green-200 rounded-full">{{ $tag->nombre }}</span>
                        @endforeach
                    </div>
                    <p class="font-bold text-green-700 dark:text-green-400">${{ number_format($vianda->precio_unitario, 2) }}</p>
                </div>
            </div>
            @empty
            <p class="col-span-4 text-center text-gray-500">No hay viandas disponibles aún.</p>
            @endforelse
        </div>
        <div class="text-center mt-8">
            <a href="{{ route('publico.catalogo') }}" class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">Ver todas las viandas</a>
        </div>
    </div>
</div>
@endsection
