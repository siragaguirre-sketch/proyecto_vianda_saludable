<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Domicilios de Entrega</h2>
                <p class="text-sm text-gray-500 mt-0.5">Direcciones de entrega registradas</p>
            </div>
            <a href="{{ route('domicilios-entrega.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nuevo Domicilio
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $domicilios->total() }}</span> registros encontrados
            </p>
            <div class="flex gap-2">
                <input type="text" placeholder="Buscar..." class="text-sm border-gray-200 rounded-lg focus:border-green-500 focus:ring-green-500">
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3.5 text-left font-semibold">ID</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Persona</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Calle</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Número</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Localidad</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Principal</th>
                    <th class="px-4 py-3.5 text-right font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($domicilios as $domicilioEntrega)
                    <tr class="hover:bg-green-50/50 transition-colors">
                        <td class="px-4 py-3.5 text-gray-900 font-medium">#{{ $domicilioEntrega->id }}</td>
                        <td class="px-4 py-3.5 text-gray-700">{{ $domicilioEntrega->persona?->nombre }} {{ $domicilioEntrega->persona?->apellido ?? '-' }}</td>
                        <td class="px-4 py-3.5 text-gray-700">{{ $domicilioEntrega->calle }}</td>
                        <td class="px-4 py-3.5 text-gray-700">{{ $domicilioEntrega->numero }}</td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $domicilioEntrega->localidad }}</td>
                        <td class="px-4 py-3.5">
                            @if($domicilioEntrega->es_principal)
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    Sí
                                </span>
                            @else
                                <span class="text-gray-400 text-xs">No</span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('domicilios-entrega.show', $domicilioEntrega) }}" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Ver">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('domicilios-entrega.edit', $domicilioEntrega) }}" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('domicilios-entrega.destroy', $domicilioEntrega) }}" method="POST" onsubmit="return confirm('¿Eliminar este domicilio?')" class="inline">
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
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                <p class="text-sm font-medium">No hay domicilios registrados</p>
                                <a href="{{ route('domicilios-entrega.create') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">Crear el primer domicilio</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($domicilios->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50">
                {{ $domicilios->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
