<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Amazon — Productos relacionados con tus viandas</h2>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-4">
                <h3 class="font-semibold text-gray-800 dark:text-gray-200 mb-3">Tus viandas</h3>
                <p class="text-xs text-gray-500 mb-4">Seleccioná una vianda para ver productos relacionados en Amazon</p>
                <div class="space-y-2">
                    @forelse ($viandas as $vianda)
                        <a href="{{ route('amazon.productos', ['vianda_id' => $vianda->id]) }}"
                           class="block p-3 rounded-lg border transition {{ $viandaSeleccionada && $viandaSeleccionada->id === $vianda->id ? 'border-yellow-500 bg-yellow-50 dark:bg-yellow-900/20' : 'border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700' }}">
                            <p class="font-medium text-sm text-gray-800 dark:text-gray-200">{{ $vianda->nombre }}</p>
                            <p class="text-xs text-gray-500 mt-1">
                                @foreach ($vianda->tagsNutricionales as $tag)
                                    <span class="inline-block px-1.5 py-0.5 bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-300 rounded text-xs mr-1">{{ $tag->nombre }}</span>
                                @endforeach
                            </p>
                        </a>
                    @empty
                        <p class="text-sm text-gray-500">No hay viandas en el catálogo.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="lg:col-span-2">
            @if ($viandaSeleccionada && $results)
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200">
                        Resultados para: <span class="text-yellow-600">"{{ $viandaSeleccionada->nombre }}"</span>
                    </h3>
                    <a href="{{ route('amazon.productos') }}" class="text-sm text-gray-500 hover:text-gray-700 dark:hover:text-gray-300">Limpiar</a>
                </div>

                @if (isset($results['error']))
                    <div class="p-4 bg-red-100 dark:bg-red-900 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 rounded-lg">
                        {{ $results['error'] }}
                    </div>
                @elseif (empty($results['results']))
                    <div class="p-8 bg-white dark:bg-gray-800 rounded-lg shadow text-center text-gray-500">
                        No se encontraron productos en Amazon para "{{ $viandaSeleccionada->nombre }}".
                    </div>
                @else
                    <p class="text-sm text-gray-500 mb-4">{{ count($results['results']) }} productos encontrados</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($results['results'] as $producto)
                            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden border border-gray-200 dark:border-gray-700">
                                @if ($producto['thumbnail'])
                                    <img src="{{ $producto['thumbnail'] }}" alt="{{ $producto['title'] }}" class="w-full h-40 object-contain bg-white p-2">
                                @else
                                    <div class="h-40 flex items-center justify-center bg-gray-100 dark:bg-gray-700 text-gray-400">Sin imagen</div>
                                @endif
                                <div class="p-4">
                                    <h4 class="text-sm font-semibold text-gray-800 dark:text-gray-100 truncate" title="{{ $producto['title'] }}">{{ $producto['title'] }}</h4>
                                    @if ($producto['price'])
                                        <p class="text-lg font-bold text-yellow-700 dark:text-yellow-400 mt-1">{{ $producto['price'] }}</p>
                                    @endif
                                    <div class="flex items-center gap-2 mt-1 text-xs text-gray-500">
                                        @if ($producto['rating'])
                                            <span>★ {{ $producto['rating'] }}</span>
                                        @endif
                                        @if ($producto['reviews'])
                                            <span>({{ $producto['reviews'] }})</span>
                                        @endif
                                    </div>
                                    <a href="{{ $producto['link'] }}" target="_blank" class="mt-3 block w-full text-center px-3 py-1.5 bg-yellow-600 text-white text-sm rounded-lg hover:bg-yellow-700">
                                        Ver en Amazon
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            @else
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-8 text-center">
                    <div class="text-6xl mb-4">🛒</div>
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-200 mb-2">Productos Amazon relacionados</h3>
                    <p class="text-gray-500">Seleccioná una vianda de la lista para buscar productos relacionados en Amazon.</p>
                    <p class="text-sm text-gray-400 mt-2">La búsqueda se hace automáticamente con el nombre de la vianda.</p>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
