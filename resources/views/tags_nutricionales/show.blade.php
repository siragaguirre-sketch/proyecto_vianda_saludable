<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Tag Nutricional') }}: {{ $tagNutricional->nombre }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos del Tag') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Nombre') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $tagNutricional->nombre }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Descripción') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $tagNutricional->descripcion ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Viandas con este Tag') }}</h3>
            @forelse ($tagNutricional->viandas as $vianda)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $vianda->nombre }}</p>
                    <p class="text-xs text-gray-500">${{ number_format($vianda->precio_unitario, 2) }} - {{ $vianda->calorias ?? '-' }} cal</p>
                </div>
            @empty
                <p class="text-gray-500">{{ __('Sin viandas asociadas.') }}</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('tags-nutricionales.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
