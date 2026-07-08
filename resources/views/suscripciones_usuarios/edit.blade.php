<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Editar Suscripción de Usuario') }}</h2>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('suscripciones-usuarios.update', $suscripcionesUsuario) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Usuario') }}</label>
                <select name="usuario_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}" {{ old('usuario_id', $suscripcionesUsuario->usuario_id) == $usuario->id ? 'selected' : '' }}>{{ $usuario->email }}</option>
                    @endforeach
                </select>
                @error('usuario_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Plan') }}</label>
                <select name="plan_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($planes as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id', $suscripcionesUsuario->plan_id) == $plan->id ? 'selected' : '' }}>{{ $plan->nombre }}</option>
                    @endforeach
                </select>
                @error('plan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Fecha de Inicio') }}</label>
                <input type="date" name="fecha_inicio" value="{{ old('fecha_inicio', $suscripcionesUsuario->fecha_inicio?->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('fecha_inicio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Fecha de Fin') }}</label>
                <input type="date" name="fecha_fin" value="{{ old('fecha_fin', $suscripcionesUsuario->fecha_fin?->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                @error('fecha_fin') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Estado') }}</label>
                <select name="estado" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="Activa" {{ old('estado', $suscripcionesUsuario->estado) == 'Activa' ? 'selected' : '' }}>{{ __('Activa') }}</option>
                    <option value="Pausada" {{ old('estado', $suscripcionesUsuario->estado) == 'Pausada' ? 'selected' : '' }}>{{ __('Pausada') }}</option>
                    <option value="Cancelada" {{ old('estado', $suscripcionesUsuario->estado) == 'Cancelada' ? 'selected' : '' }}>{{ __('Cancelada') }}</option>
                    <option value="Vencida" {{ old('estado', $suscripcionesUsuario->estado) == 'Vencida' ? 'selected' : '' }}>{{ __('Vencida') }}</option>
                </select>
                @error('estado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">{{ __('Actualizar') }}</button>
                <a href="{{ route('suscripciones-usuarios.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-admin-layout>
