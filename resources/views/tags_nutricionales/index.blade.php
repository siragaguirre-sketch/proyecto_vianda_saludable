<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Tags Nutricionales</h2>
                <p class="text-sm text-gray-500 mt-0.5">Etiquetas para clasificar viandas</p>
            </div>
            <a href="{{ route('tags-nutricionales.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Nuevo Tag
            </a>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $tags->total() }}</span> registros encontrados
            </p>
            <div class="flex gap-2">
                <input type="text" placeholder="Buscar..." class="text-sm border-gray-200 rounded-lg focus:border-green-500 focus:ring-green-500">
            </div>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3.5 text-left font-semibold">ID</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Nombre</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Descripción</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Viandas</th>
                    <th class="px-4 py-3.5 text-right font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($tags as $tagNutricional)
                    <tr class="hover:bg-green-50/50 transition-colors">
                        <td class="px-4 py-3.5 text-gray-900 font-medium">#{{ $tagNutricional->id }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center px-2 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">{{ $tagNutricional->nombre }}</span>
                        </td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $tagNutricional->descripcion ?? '—' }}</td>
                        <td class="px-4 py-3.5">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-gray-50 text-gray-600 rounded-full text-xs font-medium">
                                {{ $tagNutricional->viandas_count ?? $tagNutricional->viandas->count() }} viandas
                            </span>
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('tags-nutricionales.show', $tagNutricional) }}" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Ver">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                <a href="{{ route('tags-nutricionales.edit', $tagNutricional) }}" class="p-1.5 text-amber-600 hover:bg-amber-50 rounded-lg" title="Editar">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                </a>
                                <form action="{{ route('tags-nutricionales.destroy', $tagNutricional) }}" method="POST" onsubmit="return confirm('¿Eliminar este tag?')" class="inline">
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
                        <td colspan="5" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <p class="text-sm font-medium">No hay tags registrados</p>
                                <a href="{{ route('tags-nutricionales.create') }}" class="text-sm text-green-600 hover:text-green-700 font-medium">Crear el primer tag</a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if($tags->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50">
                {{ $tags->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
