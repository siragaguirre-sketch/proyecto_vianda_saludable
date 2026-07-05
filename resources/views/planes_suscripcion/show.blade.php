<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Plan de Suscripción') }}: {{ $planSuscripcion->nombre }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos del Plan') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Nombre') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $planSuscripcion->nombre }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Frecuencia (días)') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $planSuscripcion->frecuencia_dias }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Cantidad de Viandas') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $planSuscripcion->cantidad_viandas }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Precio') }}</dt><dd class="text-gray-900 dark:text-gray-100">${{ number_format($planSuscripcion->precio, 2) }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Suscripciones Asociadas') }}</h3>
            @forelse ($planSuscripcion->suscripciones as $suscripcion)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $suscripcion->usuario?->email ?? '-' }} - {{ $suscripcion->estado }}</p>
                    <p class="text-xs text-gray-500">{{ $suscripcion->fecha_inicio?->format('d/m/Y') ?? '-' }} al {{ $suscripcion->fecha_fin?->format('d/m/Y') ?? '-' }}</p>
                </div>
            @empty
                <p class="text-gray-500">{{ __('Sin suscripciones asociadas.') }}</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('planes-suscripcion.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
