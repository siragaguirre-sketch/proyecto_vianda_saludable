<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Editar Pago') }}</h2>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('pagos.update', $pago) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Suscripción') }}</label>
                <select name="suscripcion_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($suscripciones as $suscripcion)
                        <option value="{{ $suscripcion->id }}" {{ old('suscripcion_id', $pago->suscripcion_id) == $suscripcion->id ? 'selected' : '' }}>{{ $suscripcion->usuario?->email ?? '-' }} - {{ $suscripcion->plan?->nombre ?? '-' }}</option>
                    @endforeach
                </select>
                @error('suscripcion_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Monto') }}</label>
                <input type="number" name="monto" value="{{ old('monto', $pago->monto) }}" step="0.01" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('monto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Fecha de Pago') }}</label>
                <input type="datetime-local" name="fecha_pago" value="{{ old('fecha_pago', $pago->fecha_pago?->format('Y-m-d\TH:i')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('fecha_pago') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Método de Pago') }}</label>
                <select name="metodo_pago" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    <option value="Efectivo" {{ old('metodo_pago', $pago->metodo_pago) == 'Efectivo' ? 'selected' : '' }}>{{ __('Efectivo') }}</option>
                    <option value="Transferencia" {{ old('metodo_pago', $pago->metodo_pago) == 'Transferencia' ? 'selected' : '' }}>{{ __('Transferencia') }}</option>
                    <option value="Tarjeta" {{ old('metodo_pago', $pago->metodo_pago) == 'Tarjeta' ? 'selected' : '' }}>{{ __('Tarjeta') }}</option>
                    <option value="Mercado Pago" {{ old('metodo_pago', $pago->metodo_pago) == 'Mercado Pago' ? 'selected' : '' }}>{{ __('Mercado Pago') }}</option>
                </select>
                @error('metodo_pago') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Estado del Pago') }}</label>
                <select name="estado_pago" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="Pendiente" {{ old('estado_pago', $pago->estado_pago) == 'Pendiente' ? 'selected' : '' }}>{{ __('Pendiente') }}</option>
                    <option value="Pagado" {{ old('estado_pago', $pago->estado_pago) == 'Pagado' ? 'selected' : '' }}>{{ __('Pagado') }}</option>
                    <option value="Rechazado" {{ old('estado_pago', $pago->estado_pago) == 'Rechazado' ? 'selected' : '' }}>{{ __('Rechazado') }}</option>
                    <option value="Reembolsado" {{ old('estado_pago', $pago->estado_pago) == 'Reembolsado' ? 'selected' : '' }}>{{ __('Reembolsado') }}</option>
                </select>
                @error('estado_pago') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Transacción Externa ID') }}</label>
                <input type="text" name="transaccion_externa_id" value="{{ old('transaccion_externa_id', $pago->transaccion_externa_id) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('transaccion_externa_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Comprobante URL') }}</label>
                <input type="url" name="comprobante_url" value="{{ old('comprobante_url', $pago->comprobante_url) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('comprobante_url') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">{{ __('Actualizar') }}</button>
                <a href="{{ route('pagos.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-admin-layout>
