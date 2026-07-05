<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Usuarios') }}</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">{{ __('Total') }}: {{ $usuarios->total() }}</p>
        <a href="{{ route('usuarios.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">{{ __('Nuevo Usuario') }}</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">{{ __('ID') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Email') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Rol') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Persona') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Creado') }}</th>
                    <th class="px-4 py-3 text-left">{{ __('Acciones') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($usuarios as $usuario)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $usuario->id }}</td>
                        <td class="px-4 py-3">{{ $usuario->email }}</td>
                        <td class="px-4 py-3">{{ $usuario->rol }}</td>
                        <td class="px-4 py-3">{{ $usuario->persona?->nombre }} {{ $usuario->persona?->apellido ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $usuario->created_at?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('usuarios.show', $usuario) }}" class="text-blue-600 hover:underline">{{ __('Ver') }}</a>
                            <a href="{{ route('usuarios.edit', $usuario) }}" class="text-yellow-600 hover:underline">{{ __('Editar') }}</a>
                            <form action="{{ route('usuarios.destroy', $usuario) }}" method="POST" onsubmit="return confirm('{{ __('¿Eliminar?') }}')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">{{ __('Eliminar') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-gray-500">{{ __('No hay usuarios registrados.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">{{ $usuarios->links() }}</div>
    </div>
</x-admin-layout>
