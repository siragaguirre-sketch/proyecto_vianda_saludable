<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Domicilios de Entrega') }}</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $domicilios->total() }}</p>
        <a href="{{ route('domicilios-entrega.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('Nuevo Domicilio') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Persona') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Calle') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Número') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Localidad') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Principal') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($domicilios as $domicilioEntrega)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $domicilioEntrega->id }}</td>
                        <td class="px-4 py-3">{{ $domicilioEntrega->persona?->nombre }} {{ $domicilioEntrega->persona?->apellido ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $domicilioEntrega->calle }}</td>
                        <td class="px-4 py-3">{{ $domicilioEntrega->numero }}</td>
                        <td class="px-4 py-3">{{ $domicilioEntrega->localidad }}</td>
                        <td class="px-4 py-3">{{ $domicilioEntrega->es_principal ? __('Sí') : __('No') }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('domicilios-entrega.show', $domicilioEntrega) }}" class="text-blue-600 hover:underline">{{ __('Ver') }}</a>
                            <a href="{{ route('domicilios-entrega.edit', $domicilioEntrega) }}" class="text-yellow-600 hover:underline">{{ __('Editar') }}</a>
                            <form action="{{ route('domicilios-entrega.destroy', $domicilioEntrega) }}" method="POST" onsubmit="return confirm('{{ __('¿Eliminar?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">{{ __('No hay domicilios registrados.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $domicilios->links() }}</div>
    </div>
</x-admin-layout>
