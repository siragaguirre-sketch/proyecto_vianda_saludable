<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Menú') }}: {{ $menu->nombre }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos del Menú') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm font-medium text-gray-600">Nombre</dt><dd class="text-gray-900 font-medium">{{ $menu->nombre }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-600">Descripción</dt><dd class="text-gray-900">{{ $menu->descripcion ?? '-' }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-600">Imagen</dt><dd class="text-gray-900">@if ($menu->imagen) <div class="admin-img mt-1"><img src="{{ str_starts_with($menu->imagen, 'http') ? $menu->imagen : asset('storage/' . $menu->imagen) }}" alt="{{ $menu->nombre }}" class="h-32 w-full object-cover"></div> @else - @endif</dd></div>
                <div><dt class="text-sm font-medium text-gray-600">Fecha de Inicio</dt><dd class="text-gray-900 font-medium">{{ $menu->fecha_inicio?->format('d/m/Y') ?? '-' }}</dd></div>
                <div><dt class="text-sm font-medium text-gray-600">Fecha de Fin</dt><dd class="text-gray-900 font-medium">{{ $menu->fecha_fin?->format('d/m/Y') ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Viandas Asignadas') }}</h3>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-gray-600 dark:text-gray-300">
                            <th class="px-3 py-2 text-left">{{ __('Vianda') }}</th>
                            <th class="px-3 py-2 text-left">{{ __('Día') }}</th>
                            <th class="px-3 py-2 text-left">{{ __('Tipo') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                        @forelse ($menu->menuViandas as $mv)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-3 py-2">{{ $mv->vianda?->nombre ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $mv->dia_semana ?? '-' }}</td>
                                <td class="px-3 py-2">{{ $mv->tipo_comida ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="px-3 py-4 text-center text-gray-500">{{ __('Sin viandas asignadas.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('menus.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
