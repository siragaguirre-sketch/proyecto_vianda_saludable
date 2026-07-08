<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Solicitudes de contratación</h2>
                <p class="text-sm text-gray-500 mt-0.5">Personas interesadas en el servicio</p>
            </div>
        </div>
    </x-slot>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div class="px-4 py-3 border-b border-gray-100 bg-gray-50/50 flex items-center justify-between">
            <p class="text-sm text-gray-500">
                <span class="font-medium text-gray-700">{{ $interesados->total() }}</span> solicitudes encontradas
            </p>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3.5 text-left font-semibold">Nombre</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Email</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Teléfono</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Plan</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Pago</th>
                    <th class="px-4 py-3.5 text-left font-semibold">Fecha</th>
                    <th class="px-4 py-3.5 text-center font-semibold">Estado</th>
                    <th class="px-4 py-3.5 text-right font-semibold">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($interesados as $item)
                    <tr class="hover:bg-green-50/50 transition-colors">
                        <td class="px-4 py-3.5">
                            <p class="text-gray-900 font-medium">{{ $item->nombre_completo }}</p>
                        </td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $item->email }}</td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $item->telefono ?? '—' }}</td>
                        <td class="px-4 py-3.5 text-gray-600">{{ $item->plan?->nombre ?? 'Sin plan' }}</td>
                        <td class="px-4 py-3.5 text-gray-600 capitalize">{{ $item->metodo_pago ?? '—' }}</td>
                        <td class="px-4 py-3.5 text-gray-500 text-xs">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3.5 text-center">
                            @if ($item->estado === 'pendiente')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-amber-50 text-amber-700 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                                    Pendiente
                                </span>
                            @elseif ($item->estado === 'aceptado')
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                    Aceptado
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-red-50 text-red-700 rounded-full text-xs font-medium">
                                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                                    Rechazado
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3.5 text-right">
                            <div class="flex items-center justify-end gap-1">
                                <a href="{{ route('interesados.show', $item) }}" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Ver detalle">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                </a>
                                @if ($item->estado === 'pendiente')
                                    <form action="{{ route('interesados.aceptar', $item) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="p-1.5 text-green-600 hover:bg-green-50 rounded-lg" title="Aceptar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                        </button>
                                    </form>
                                    <form action="{{ route('interesados.rechazar', $item) }}" method="POST" class="inline">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg" title="Rechazar" onclick="return confirm('¿Rechazar esta solicitud?')">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-12 text-center">
                            <div class="flex flex-col items-center gap-2 text-gray-400">
                                <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                <p class="text-sm font-medium">No hay solicitudes registradas</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        @if ($interesados->hasPages())
            <div class="px-4 py-3 border-t border-gray-100 bg-gray-50/50">
                {{ $interesados->links() }}
            </div>
        @endif
    </div>
</x-admin-layout>
