<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Editar Domicilio de Entrega') }}</h2>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('domicilios-entrega.update', $domicilioEntrega) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Persona') }}</label>
                <select name="persona_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($personas as $persona)
                        <option value="{{ $persona->id }}" {{ old('persona_id', $domicilioEntrega->persona_id) == $persona->id ? 'selected' : '' }}>{{ $persona->nombre }} {{ $persona->apellido }}</option>
                    @endforeach
                </select>
                @error('persona_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Calle') }}</label>
                <input type="text" name="calle" value="{{ old('calle', $domicilioEntrega->calle) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('calle') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Número') }}</label>
                <input type="text" name="numero" value="{{ old('numero', $domicilioEntrega->numero) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('numero') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Piso / Depto') }}</label>
                <input type="text" name="piso_depto" value="{{ old('piso_depto', $domicilioEntrega->piso_depto) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('piso_depto') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Localidad') }}</label>
                <input type="text" name="localidad" value="{{ old('localidad', $domicilioEntrega->localidad) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('localidad') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Indicaciones') }}</label>
                <textarea name="indicaciones" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('indicaciones', $domicilioEntrega->indicaciones) }}</textarea>
                @error('indicaciones') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="es_principal" id="es_principal" value="1" {{ old('es_principal', $domicilioEntrega->es_principal) ? 'checked' : '' }} class="rounded border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-green-500 focus:ring-green-500">
                <label for="es_principal" class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Domicilio principal') }}</label>
                @error('es_principal') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">{{ __('Actualizar') }}</button>
                <a href="{{ route('domicilios-entrega.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-admin-layout>
