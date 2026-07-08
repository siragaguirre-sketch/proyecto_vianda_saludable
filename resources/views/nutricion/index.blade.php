<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Información Nutricional — FatSecret</h2>
    </x-slot>

    <div class="mb-4 p-4 bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg text-sm text-blue-700 dark:text-blue-200">
        Consultá información nutricional de alimentos usando la base de datos de FatSecret.
    </div>

    <form action="{{ route('nutricion.buscar') }}" method="GET" class="mb-6">
        <div class="flex gap-3">
            <input type="text" name="q" value="{{ old('q', $query ?? '') }}" placeholder="Ej: pollo, quinoa, lentejas..."
                   class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
            <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 font-medium">Buscar</button>
        </div>
    </form>

    @if (!empty($sugerencias) && empty($query))
        <div class="mb-6">
            <p class="text-sm text-gray-500 mb-2">Sugerencias de búsqueda:</p>
            <div class="flex flex-wrap gap-2">
                @foreach ($sugerencias as $sug)
                    <a href="{{ route('nutricion.buscar', ['q' => $sug]) }}" class="px-3 py-1.5 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded-full text-sm hover:bg-blue-100 dark:hover:bg-blue-800 hover:text-blue-700 dark:hover:text-blue-300 transition">
                        {{ $sug }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @isset($results)
        @if (isset($results['error']))
            <div class="p-4 bg-red-100 dark:bg-red-900 border border-red-300 dark:border-red-700 text-red-700 dark:text-red-300 rounded-lg">
                {{ $results['error'] }}
            </div>
        @elseif (empty($results['results']))
            <div class="p-8 bg-white dark:bg-gray-800 rounded-lg shadow text-center text-gray-500">
                No se encontraron alimentos para "{{ $query }}".
            </div>
        @else
            <p class="text-sm text-gray-500 mb-4">{{ count($results['results']) }} resultados para <strong>"{{ $results['query'] }}"</strong></p>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach ($results['results'] as $food)
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden border border-gray-200 dark:border-gray-700">
                        @if ($food['thumbnail'])
                            <img src="{{ $food['thumbnail'] }}" alt="{{ $food['name'] }}" class="w-full h-36 object-cover">
                        @else
                            <div class="h-36 flex items-center justify-center bg-gradient-to-br from-blue-100 to-blue-200 dark:from-blue-900 dark:to-blue-800">
                                <span class="text-4xl">🍽️</span>
                            </div>
                        @endif
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800 dark:text-gray-100">{{ $food['name'] }}</h3>
                            @if ($food['brand'])
                                <p class="text-xs text-gray-400">{{ $food['brand'] }}</p>
                            @endif
                            <div class="grid grid-cols-3 gap-2 mt-3 text-center text-xs">
                                <div class="bg-orange-50 dark:bg-orange-900/30 rounded p-1.5">
                                    <p class="font-bold text-orange-600 dark:text-orange-400">{{ $food['calories'] ?: '-' }}</p>
                                    <p class="text-gray-500">Calorías</p>
                                </div>
                                <div class="bg-red-50 dark:bg-red-900/30 rounded p-1.5">
                                    <p class="font-bold text-red-600 dark:text-red-400">{{ $food['fat'] ?: '-' }}</p>
                                    <p class="text-gray-500">Grasa</p>
                                </div>
                                <div class="bg-green-50 dark:bg-green-900/30 rounded p-1.5">
                                    <p class="font-bold text-green-600 dark:text-green-400">{{ $food['protein'] ?: '-' }}</p>
                                    <p class="text-gray-500">Proteína</p>
                                </div>
                            </div>
                            @if ($food['carbs'])
                                <p class="text-xs text-center text-gray-400 mt-2">Carbohidratos: {{ $food['carbs'] }}</p>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    @endisset
</x-admin-layout>
