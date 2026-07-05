<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Domicilio de Entrega') }}: {{ $domicilioEntrega->calle }} {{ $domicilioEntrega->numero }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Dirección') }}</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">{{ __('Calle') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->calle }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Número') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->numero }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Piso / Depto') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->piso_depto ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Localidad') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->localidad }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Indicaciones') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->indicaciones ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">{{ __('Principal') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->es_principal ? __('Sí') : __('No') }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">{{ __('Persona') }}</h3>
            @if ($domicilioEntrega->persona)
                <dl class="space-y-3">
                    <div><dt class="text-sm text-gray-500">{{ __('Nombre') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->persona->nombre }} {{ $domicilioEntrega->persona->apellido }}</dd></div>
                    <div><dt class="text-sm text-gray-500">{{ __('Teléfono') }}</dt><dd class="text-gray-900 dark:text-gray-100">{{ $domicilioEntrega->persona->telefono ?? '-' }}</dd></div>
                </dl>
            @else
                <p class="text-gray-500">{{ __('Sin persona asociada.') }}</p>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('domicilios-entrega.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Volver') }}</a>
    </div>
</x-admin-layout>
