<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Persona: {{ $persona->nombre }} {{ $persona->apellido }}</h2>
    </x-slot>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Datos Personales</h3>
            <dl class="space-y-3">
                <div><dt class="text-sm text-gray-500">Nombre</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->nombre }}</dd></div>
                <div><dt class="text-sm text-gray-500">Apellido</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->apellido }}</dd></div>
                <div><dt class="text-sm text-gray-500">DNI</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->dni ?? '-' }}</dd></div>
                <div><dt class="text-sm text-gray-500">Teléfono</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->telefono ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Usuario Asociado</h3>
            @if ($persona->usuario)
                <dl class="space-y-3">
                    <div><dt class="text-sm text-gray-500">Email</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->usuario->email }}</dd></div>
                    <div><dt class="text-sm text-gray-500">Rol</dt><dd class="text-gray-900 dark:text-gray-100">{{ $persona->usuario->rol }}</dd></div>
                </dl>
            @else
                <p class="text-gray-500">Sin usuario registrado.</p>
            @endif
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Domicilios</h3>
            @forelse ($persona->domiciliosEntrega as $domicilio)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $domicilio->calle }} {{ $domicilio->numero }}, {{ $domicilio->localidad }}</p>
                    @if ($domicilio->es_principal) <span class="text-xs text-blue-600">Principal</span> @endif
                </div>
            @empty
                <p class="text-gray-500">Sin domicilios registrados.</p>
            @endforelse
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Preferencias</h3>
            @forelse ($persona->preferenciasUsuario as $pref)
                <div class="mb-2 p-3 bg-gray-50 dark:bg-gray-700 rounded">
                    <p class="text-gray-900 dark:text-gray-100">{{ $pref->tagNutricional->nombre }}</p>
                    <span class="text-xs {{ $pref->tipo_preferencia === 'Excluir' ? 'text-red-600' : 'text-green-600' }}">{{ $pref->tipo_preferencia }}</span>
                </div>
            @empty
                <p class="text-gray-500">Sin preferencias registradas.</p>
            @endforelse
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('personas.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">Volver</a>
    </div>
</x-admin-layout>
