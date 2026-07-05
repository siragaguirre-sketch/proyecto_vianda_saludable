<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Planes de Suscripción') }}</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $planes->total() }}</p>
        <a href="{{ route('planes-suscripcion.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('Nuevo Plan') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Nombre') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Frecuencia (días)') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Cant. Viandas') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Precio') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($planes as $planSuscripcion)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $planSuscripcion->id }}</td>
                        <td class="px-4 py-3">{{ $planSuscripcion->nombre }}</td>
                        <td class="px-4 py-3">{{ $planSuscripcion->frecuencia_dias }}</td>
                        <td class="px-4 py-3">{{ $planSuscripcion->cantidad_viandas }}</td>
                        <td class="px-4 py-3">${{ number_format($planSuscripcion->precio, 2) }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('planes-suscripcion.show', $planSuscripcion) }}" class="text-blue-600 hover:underline">{{ __('Ver') }}</a>
                            <a href="{{ route('planes-suscripcion.edit', $planSuscripcion) }}" class="text-yellow-600 hover:underline">{{ __('Editar') }}</a>
                            <form action="{{ route('planes-suscripcion.destroy', $planSuscripcion) }}" method="POST" onsubmit="return confirm('{{ __('¿Eliminar?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('No hay planes registrados.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $planes->links() }}</div>
    </div>
</x-admin-layout>
