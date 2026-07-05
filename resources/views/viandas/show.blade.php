<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Vianda') }}: {{ $vianda->nombre }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos de la Vianda') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Nombre') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $vianda->nombre }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Descripción') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $vianda->descripcion ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Calorías') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $vianda->calorias ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Stock Disponible') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $vianda->stock_disponible }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Precio Unitario') }}</dt><dd class="text-gray-900 dark:text-gray-100">${{ number_format($vianda->precio_unitario, 2) }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Tags Nutricionales') }}</h3>
            @forelse ($vianda->tagsNutricionales as $tag)
                <span class="inline-block px-3 py-1 mr-2 mb-2 text-sm bg-blue-100 dark:bg-blue-900 text-blue-800 dark:text-blue-200 rounded-full">{{ $tag->nombre }}</span>
            @empty
                <p class="text-gray-500">{{ __('Sin tags asignados.') }}</p>
            @endforelse
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Menús donde aparece') }}</h3>
            @forelse ($vianda->menuViandas as $mv)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $mv->menu?->nombre ?? '-' }}</p>
                    <p class="text-xs text-gray-500">{{ $mv->dia_semana ?? '-' }} - {{ $mv->tipo_comida ?? '-' }}</p>
                </div>
            @empty
                <p class="text-gray-500">{{ __('Sin menús asociados.') }}</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('viandas.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
