<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Suscripciones de Usuarios') }}</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $suscripciones->total() }}</p>
        <a href="{{ route('suscripciones-usuarios.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('Nueva Suscripción') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Usuario') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Plan') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Inicio') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Fin') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Estado') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($suscripciones as $suscripcionesUsuario)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->id }}</td>
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->usuario?->email ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->plan?->nombre ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->fecha_inicio?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $suscripcionesUsuario->estado }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('suscripciones-usuarios.show', $suscripcionesUsuario) }}" class="text-blue-600 hover:underline">{{ __('Ver') }}</a>
                            <a href="{{ route('suscripciones-usuarios.edit', $suscripcionesUsuario) }}" class="text-yellow-600 hover:underline">{{ __('Editar') }}</a>
                            <form action="{{ route('suscripciones-usuarios.destroy', $suscripcionesUsuario) }}" method="POST" onsubmit="return confirm('{{ __('¿Eliminar?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">{{ __('No hay suscripciones registradas.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $suscripciones->links() }}</div>
    </div>
</x-admin-layout>
