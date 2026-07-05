<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Suscripción') }}: {{ $suscripcionesUsuario->usuario?->email ?? '-' }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos de la Suscripción') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Usuario') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $suscripcionesUsuario->usuario?->email ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Plan') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $suscripcionesUsuario->plan?->nombre ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Fecha de Inicio') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $suscripcionesUsuario->fecha_inicio?->format('d/m/Y') ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Fecha de Fin') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $suscripcionesUsuario->fecha_fin?->format('d/m/Y') ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Estado') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $suscripcionesUsuario->estado }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Pagos') }}</h3>
            @forelse ($suscripcionesUsuario->pagos as $pago)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">${{ number_format($pago->monto, 2) }} - {{ $pago->estado_pago }}</p>
                    <p class="text-xs text-gray-500">{{ $pago->fecha_pago?->format('d/m/Y') ?? '-' }} - {{ $pago->metodo_pago ?? '-' }}</p>
                </div>
            @empty
                <p class="text-gray-500">{{ __('Sin pagos registrados.') }}</p>
            @endforelse
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Entregas') }}</h3>
            @forelse ($suscripcionesUsuario->entregasDiarias as $entrega)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $entrega->vianda?->nombre ?? '-' }} - {{ $entrega->estado }}</p>
                    <p class="text-xs text-gray-500">{{ $entrega->fecha_entrega?->format('d/m/Y') ?? '-' }} - {{ $entrega->bloque_horario ?? '-' }}</p>
                </div>
            @empty
                <p class="text-gray-500">{{ __('Sin entregas registradas.') }}</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('suscripciones-usuarios.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
