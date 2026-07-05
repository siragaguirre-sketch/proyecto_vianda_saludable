<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Entrega Diaria') }}: #{{ $entregasDiaria->id }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos de la Entrega') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Vianda') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->vianda?->nombre ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Fecha de Entrega') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->fecha_entrega?->format('d/m/Y') ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Bloque Horario') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->bloque_horario ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Estado') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->estado }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Notas') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->notas_repartidor ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Suscripción Asociada') }}</h3>
            @if ($entregasDiaria->suscripcion)
                <dl class="space-y-3">
                    <div><dt class="text-sm text-gray-500">{{ __('Usuario') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->suscripcion->usuario?->email ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Plan') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->suscripcion->plan?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Estado Suscripción') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->suscripcion->estado }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Domicilio') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $entregasDiaria->domicilio?->calle ?? '-' }} {{ $entregasDiaria->domicilio?->numero ?? '' }}, {{ $entregasDiaria->domicilio?->localidad ?? '-' }}</dd></div>
                </dl>
            @else
                <p class="text-gray-500">{{ __('Sin suscripción asociada.') }}</p>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('entregas-diarias.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
