@extends('publico.layouts.publico')
@section('titulo', 'Catálogo')

@section('contenido')
<div class="max-w-7xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">Catálogo de Viandas</h1>
    <p class="text-gray-500 dark:text-gray-400 mb-8">Descubrí todas nuestras opciones saludables</p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($viandas as $vianda)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md overflow-hidden border border-green-100 dark:border-green-900">
            <div class="h-40 bg-gradient-to-br from-green-300 to-green-600 flex items-center justify-center">
                <span class="text-5xl">🍱</span>
            </div>
            <div class="p-5">
                <h3 class="text-xl font-bold text-gray-800 dark:text-gray-100">{{ $vianda->nombre }}</h3>
                @if ($vianda->descripcion)
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $vianda->descripcion }}</p>
                @endif
                <div class="flex flex-wrap gap-1 my-3">
                    @foreach ($vianda->tagsNutricionales as $tag)
                        <span class="text-xs px-2 py-1 bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-300 rounded-full">{{ $tag->nombre }}</span>
                    @endforeach
                </div>
                <div class="flex items-center justify-between mt-4">
                    <div>
                        <p class="text-2xl font-bold text-green-700 dark:text-green-400">${{ number_format($vianda->precio_unitario, 2) }}</p>
                        @if ($vianda->calorias)
                            <p class="text-xs text-gray-400">{{ $vianda->calorias }} kcal</p>
                        @endif
                    </div>
                    <a href="{{ route('publico.registro') }}" class="px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">Contratar</a>
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-3 text-center py-20">
            <p class="text-gray-500 text-lg">No hay viandas disponibles en este momento.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-8">
        {{ $viandas->links() }}
    </div>
</div>
@endsection
