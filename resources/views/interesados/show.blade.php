<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Detalle de solicitud</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $interesado->nombre_completo }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('interesados.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
            <div class="flex justify-between items-start">
                <h3 class="text-lg font-semibold text-gray-900">Datos del solicitante</h3>
                @if ($interesado->estado === 'pendiente')
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-amber-50 text-amber-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full"></span>
                        Pendiente
                    </span>
                @elseif ($interesado->estado === 'aceptado')
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-50 text-green-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                        Aceptado
                    </span>
                @else
                    <span class="inline-flex items-center gap-1 px-3 py-1 bg-red-50 text-red-700 rounded-full text-xs font-medium">
                        <span class="w-1.5 h-1.5 bg-red-500 rounded-full"></span>
                        Rechazado
                    </span>
                @endif
            </div>

            <dl class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Nombre completo</dt>
                    <dd class="text-sm text-gray-900 font-medium">{{ $interesado->nombre_completo }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="text-sm text-gray-900">{{ $interesado->email }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Teléfono</dt>
                    <dd class="text-sm text-gray-900">{{ $interesado->telefono ?? '—' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-600 font-medium">Plan de interés</dt>
                    <dd class="text-sm text-gray-900 font-semibold">{{ $interesado->plan?->nombre ?? 'Sin plan específico' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-600 font-medium">Menú seleccionado</dt>
                    <dd class="text-sm text-gray-900 font-semibold">{{ $interesado->menu?->nombre ?? 'Sin menú específico' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Fecha de solicitud</dt>
                    <dd class="text-sm text-gray-900">{{ $interesado->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Método de pago</dt>
                    <dd class="text-sm text-gray-900 font-medium capitalize">{{ $interesado->metodo_pago ?? '—' }}</dd>
                </div>
                @if ($interesado->datos_pago)
                <div class="py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500 mb-1">Datos del pago</dt>
                    <dd class="text-sm text-gray-900">
                        <ul class="space-y-1">
                            @foreach ($interesado->datos_pago as $key => $value)
                                @if ($value)
                                    <li class="flex justify-between">
                                        <span class="text-gray-500 text-xs capitalize">{{ str_replace('_', ' ', $key) }}</span>
                                        <span class="font-medium">{{ $value }}</span>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </dd>
                </div>
                @endif
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Mensaje</dt>
                    <dd class="text-sm text-gray-900 text-right max-w-xs">{{ $interesado->mensaje ?? 'Sin mensaje' }}</dd>
                </div>
            </dl>

            @if ($interesado->estado === 'pendiente')
                <div class="flex gap-3 pt-4 border-t border-gray-100">
                    <form action="{{ route('interesados.aceptar', $interesado) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm font-medium">Aceptar solicitud</button>
                    </form>
                    <form action="{{ route('interesados.rechazar', $interesado) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 text-sm font-medium" onclick="return confirm('¿Rechazar esta solicitud?')">Rechazar</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</x-admin-layout>
