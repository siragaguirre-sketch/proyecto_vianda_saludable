<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Personas</h2>
    </x-slot>

    <div class="flex justify-between items-center mb-4">
        <p class="text-gray-600 dark:text-gray-400">Total: {{ $personas->total() }}</p>
        <a href="{{ route('personas.create') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Nueva Persona</a>
    </div>

    <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-600 dark:text-gray-300">
                <tr>
                    <th class="px-4 py-3 text-left">ID</th>
                    <th class="px-4 py-3 text-left">Nombre</th>
                    <th class="px-4 py-3 text-left">Apellido</th>
                    <th class="px-4 py-3 text-left">DNI</th>
                    <th class="px-4 py-3 text-left">Teléfono</th>
                    <th class="px-4 py-3 text-left">Usuario</th>
                    <th class="px-4 py-3 text-left">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                @forelse ($personas as $persona)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                        <td class="px-4 py-3">{{ $persona->id }}</td>
                        <td class="px-4 py-3">{{ $persona->nombre }}</td>
                        <td class="px-4 py-3">{{ $persona->apellido }}</td>
                        <td class="px-4 py-3">{{ $persona->dni ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $persona->telefono ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $persona->usuario?->email ?? 'Sin usuario' }}</td>
                        <td class="px-4 py-3 flex gap-2">
                            <a href="{{ route('personas.show', $persona) }}" class="text-blue-600 hover:underline">Ver</a>
                            <a href="{{ route('personas.edit', $persona) }}" class="text-yellow-600 hover:underline">Editar</a>
                            <form action="{{ route('personas.destroy', $persona) }}" method="POST" onsubmit="return confirm('¿Eliminar?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No hay personas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200 dark:border-gray-700">
            {{ $personas->links() }}
        </div>
    </div>
</x-admin-layout>
