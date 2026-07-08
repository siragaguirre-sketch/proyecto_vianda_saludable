<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Pago') }}: ${{ number_format($pago->monto, 2) }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Datos del Pago') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Monto') }}</dt><dd class="text-gray-900 dark:text-gray-100">${{ number_format($pago->monto, 2) }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Fecha de Pago') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->fecha_pago?->format('d/m/Y H:i') ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Método') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->metodo_pago ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Estado') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->estado_pago }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Transacción Externa') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->transaccion_externa_id ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Comprobante') }}</dt><dd class="text-gray-900 dark:text-gray-100">@if($pago->comprobante_url) <a href="{{ $pago->comprobante_url }}" target="_blank" class="text-green-600 hover:underline">{{ __('Ver comprobante') }}</a> @else - @endif</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Suscripción Asociada') }}</h3>
            @if ($pago->suscripcion)
                <dl class="space-y-3">
                    <div><dt class="text-sm text-gray-500">{{ __('Usuario') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->suscripcion->usuario?->email ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Plan') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->suscripcion->plan?->nombre ?? '-' }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Estado') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $pago->suscripcion->estado }}</dd></div>
                </dl>
            @else
                <p class="text-gray-500">{{ __('Sin suscripción asociada.') }}</p>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('pagos.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
