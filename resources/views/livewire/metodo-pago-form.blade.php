<div class="border-t border-gray-200 dark:border-gray-700 pt-5">
    <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-3">Método de pago</h3>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-4">Seleccioná cómo preferís abonar tu suscripción.</p>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-4">
        <button type="button" wire:click="seleccionar('debito_credito')" class="relative flex items-center gap-3 p-4 rounded-xl border-2 text-left transition-all {{ $metodoPago === 'debito_credito' ? 'border-blue-500 bg-blue-50 dark:bg-blue-900/20' : 'border-gray-200 dark:border-gray-600 hover:border-blue-300' }}">
            <span class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
            </span>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Débito / Crédito</p>
                <p class="text-xs text-gray-500">Tarjeta bancaria</p>
            </div>
            @if ($metodoPago === 'debito_credito')
                <span class="absolute top-2 right-2 w-5 h-5 bg-blue-500 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </span>
            @endif
        </button>

        <button type="button" wire:click="seleccionar('efectivo')" class="relative flex items-center gap-3 p-4 rounded-xl border-2 text-left transition-all {{ $metodoPago === 'efectivo' ? 'border-green-500 bg-green-50 dark:bg-green-900/20' : 'border-gray-200 dark:border-gray-600 hover:border-green-300' }}">
            <span class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Efectivo</p>
                <p class="text-xs text-gray-500">Al recibir las viandas</p>
            </div>
            @if ($metodoPago === 'efectivo')
                <span class="absolute top-2 right-2 w-5 h-5 bg-green-500 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </span>
            @endif
        </button>

        <button type="button" wire:click="seleccionar('transferencia')" class="relative flex items-center gap-3 p-4 rounded-xl border-2 text-left transition-all {{ $metodoPago === 'transferencia' ? 'border-cyan-500 bg-cyan-50 dark:bg-cyan-900/20' : 'border-gray-200 dark:border-gray-600 hover:border-cyan-300' }}">
            <span class="w-10 h-10 bg-cyan-100 rounded-lg flex items-center justify-center shrink-0">
                <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M3 10v11m18-11v11"/></svg>
            </span>
            <div>
                <p class="text-sm font-medium text-gray-900 dark:text-white">Transferencia</p>
                <p class="text-xs text-gray-500">A nuestra cuenta</p>
            </div>
            @if ($metodoPago === 'transferencia')
                <span class="absolute top-2 right-2 w-5 h-5 bg-cyan-500 rounded-full flex items-center justify-center">
                    <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                </span>
            @endif
        </button>
    </div>

    <input type="hidden" name="metodo_pago" value="{{ $metodoPago }}">

    @if ($metodoPago === 'debito_credito')
        <div class="space-y-3 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-xl">
            <p class="text-sm font-semibold text-blue-800 dark:text-blue-200">Datos de la tarjeta</p>
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300 mb-1">Banco</label>
                <input type="text" name="datos[banco]" wire:model="banco" class="w-full rounded-lg border-blue-300 dark:border-blue-700 dark:bg-gray-700 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300 mb-1">Titular de la tarjeta</label>
                <input type="text" name="datos[titular]" wire:model="titular" class="w-full rounded-lg border-blue-300 dark:border-blue-700 dark:bg-gray-700 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300 mb-1">CVV <span class="text-red-500">*</span></label>
                <input type="text" name="datos[cvv]" wire:model="cvv" required class="w-full rounded-lg border-blue-300 dark:border-blue-700 dark:bg-gray-700 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="123">
            </div>
            <div>
                <label class="block text-xs font-medium text-blue-700 dark:text-blue-300 mb-1">Fecha de vencimiento <span class="text-red-500">*</span></label>
                <input type="text" name="datos[fecha_vencimiento]" wire:model="fecha_vencimiento" required class="w-full rounded-lg border-blue-300 dark:border-blue-700 dark:bg-gray-700 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="MM/AA">
            </div>
        </div>
    @elseif ($metodoPago === 'efectivo')
        <div class="p-4 bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-xl">
            <div class="flex items-center gap-2 mb-2">
                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-semibold text-green-800 dark:text-green-200">Pago en efectivo</span>
            </div>
            <p class="text-sm text-green-700 dark:text-green-300">Abonás el total al momento de recibir tus viandas. No se requieren datos adicionales.</p>
        </div>
    @elseif ($metodoPago === 'transferencia')
        <div class="p-4 bg-cyan-50 dark:bg-cyan-900/20 border border-cyan-200 dark:border-cyan-800 rounded-xl">
            <div class="flex items-center gap-2 mb-3">
                <svg class="w-5 h-5 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span class="text-sm font-semibold text-cyan-800 dark:text-cyan-200">Datos para transferir</span>
            </div>
            <div class="space-y-2 text-sm text-cyan-700 dark:text-cyan-300">
                <div class="flex justify-between py-1 border-b border-cyan-100 dark:border-cyan-800">
                    <span>Alias</span>
                    <span class="font-medium text-cyan-900 dark:text-cyan-100 select-all">viandas.salud.fsa</span>
                </div>
                <div class="flex justify-between py-1 border-b border-cyan-100 dark:border-cyan-800">
                    <span>Titular</span>
                    <span class="font-medium">LiteFood S.R.L.</span>
                </div>
                <div class="flex justify-between py-1">
                    <span>CUIL / DNI</span>
                    <span class="font-medium">30-12345678-9</span>
                </div>
            </div>
            <p class="mt-3 text-xs text-cyan-600 dark:text-cyan-400">Una vez realizada la transferencia, envianos el comprobante y procesaremos tu suscripción.</p>
        </div>
    @endif

    @error('metodo_pago') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
</div>
