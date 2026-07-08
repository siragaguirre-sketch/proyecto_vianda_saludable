<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Suscripciones de Usuarios</h2>
                <p class="text-sm text-gray-500 mt-0.5">Suscripciones activas e inactivas</p>
            </div>
            <a href="{{ route('suscripciones-usuarios.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nueva Suscripción
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $suscripciones->total() }}</span> registros encontrados
            </p>
            <div class="flex gap-2">
                <input type="text" placeholder="Buscar..." class="text-sm border-gray-200 rounded-lg focus:border-green-500 focus:ring-green-500">
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3.5 text-left font-semibold">ID</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Usuario</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Plan</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Inicio</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Fin</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Estado</th>
                    <th class="px-4 py-3.5 text-right font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($suscripciones as $suscripcionesUsuario)
                    <tr class="hover:bg-green-50/50 transition-colors">
                        <td class="px-4 py-3.5 text-gray-900 font-medium">#{{ $suscripcionesUsuario->id }}</td>
                        <td class="px-4 py-3.5 text-gray-700">{{ $suscripcionesUsuario->usuario?->email ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-gray-700">{{ $suscripcionesUsuario->plan?->nombre ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $suscripcionesUsuario->fecha_inicio?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $suscripcionesUsuario->fecha_fin?->format('d/m/Y') ?? '-' }}</td>
                        <td class="px-4 py-3.5">
                            @php
                                $estadoClass = match($suscripcionesUsuario->estado) {
                                    'activo' => 'bg-green-50 text-green-700',
                                    'inactivo' => 'bg-red-50 text-red-700',
                                    'pausado' => 'bg-yellow-50 text-yellow-700',
                                    'cancelado' => 'bg-gray-100 text-gray-500',
                                    default => 'bg-gray-50 text-gray-600',
                                };
                            @endphp
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $estadoClass }}">
                                {{ $suscripcionesUsuario->estado }}
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('suscripciones-usuarios.show', $suscripcionesUsuario) }}" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Ver">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('suscripciones-usuarios.edit', $suscripcionesUsuario) }}" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('suscripciones-usuarios.destroy', $suscripcionesUsuario) }}" method="POST" onsubmit="return confirm('¿Eliminar esta suscripción?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg" title="Eliminar">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                <p class="text-sm font-medium">No hay suscripciones registradas</p>
                                <a href="{{ route('suscripciones-usuarios.create') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">Crear la primera suscripción</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($suscripciones->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50">
                {{ $suscripciones->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
