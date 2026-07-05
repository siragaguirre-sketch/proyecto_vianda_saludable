<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Menús') }}</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $menus->total() }}</p>
        <a href="{{ route('menus.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('Nuevo Menú') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Nombre') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Inicio') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Fin') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Viandas') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($menus as $menu)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $menu->id }}</td>
                        <td class="px-4 py-3">{{ $menu->nombre }}</td>
                        <td class="px-4 py-3">{{ $menu->fecha_inicio?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $menu->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $menu->viandas_count ?? $menu->viandas->count() }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('menus.show', $menu) }}" class="text-blue-600 hover:underline">{{ __('Ver') }}</a>
                            <a href="{{ route('menus.edit', $menu) }}" class="text-yellow-600 hover:underline">{{ __('Editar') }}</a>
                            <form action="{{ route('menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('{{ __('¿Eliminar?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('No hay menús registrados.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $menus->links() }}</div>
    </div>
</x-admin-layout>
