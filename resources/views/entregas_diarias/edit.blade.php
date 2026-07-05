<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">{{ __('Editar Entrega Diaria') }}</h2>
    </x-slot>

    <div class="max-w-2xl bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('entregas-diarias.update', $entregasDiaria) }}" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Suscripción') }}</label>
                <select name="suscripcion_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($suscripciones as $suscripcion)
                        <option value="{{ $suscripcion->id }}" {{ old('suscripcion_id', $entregasDiaria->suscripcion_id) == $suscripcion->id ? 'selected' : '' }}>{{ $suscripcion->usuario?->email ?? '-' }} - {{ $suscripcion->plan?->nombre ?? '-' }}</option>
                    @endforeach
                </select>
                @error('suscripcion_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Vianda') }}</label>
                <select name="vianda_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($viandas as $vianda)
                        <option value="{{ $vianda->id }}" {{ old('vianda_id', $entregasDiaria->vianda_id) == $vianda->id ? 'selected' : '' }}>{{ $vianda->nombre }}</option>
                    @endforeach
                </select>
                @error('vianda_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Domicilio de Entrega') }}</label>
                <select name="domicilio_id" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    @foreach ($domicilios as $domicilio)
                        <option value="{{ $domicilio->id }}" {{ old('domicilio_id', $entregasDiaria->domicilio_id) == $domicilio->id ? 'selected' : '' }}>{{ $domicilio->calle }} {{ $domicilio->numero }}, {{ $domicilio->localidad }}</option>
                    @endforeach
                </select>
                @error('domicilio_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Fecha de Entrega') }}</label>
                <input type="date" name="fecha_entrega" value="{{ old('fecha_entrega', $entregasDiaria->fecha_entrega?->format('Y-m-d')) }}" required class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                @error('fecha_entrega') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Bloque Horario') }}</label>
                <select name="bloque_horario" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">{{ __('Seleccionar...') }}</option>
                    <option value="Mañana" {{ old('bloque_horario', $entregasDiaria->bloque_horario) == 'Mañana' ? 'selected' : '' }}>{{ __('Mañana') }}</option>
                    <option value="Mediodía" {{ old('bloque_horario', $entregasDiaria->bloque_horario) == 'Mediodía' ? 'selected' : '' }}>{{ __('Mediodía') }}</option>
                    <option value="Tarde" {{ old('bloque_horario', $entregasDiaria->bloque_horario) == 'Tarde' ? 'selected' : '' }}>{{ __('Tarde') }}</option>
                    <option value="Noche" {{ old('bloque_horario', $entregasDiaria->bloque_horario) == 'Noche' ? 'selected' : '' }}>{{ __('Noche') }}</option>
                </select>
                @error('bloque_horario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Estado') }}</label>
                <select name="estado" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="Pendiente" {{ old('estado', $entregasDiaria->estado) == 'Pendiente' ? 'selected' : '' }}>{{ __('Pendiente') }}</option>
                    <option value="En preparación" {{ old('estado', $entregasDiaria->estado) == 'En preparación' ? 'selected' : '' }}>{{ __('En preparación') }}</option>
                    <option value="En camino" {{ old('estado', $entregasDiaria->estado) == 'En camino' ? 'selected' : '' }}>{{ __('En camino') }}</option>
                    <option value="Entregado" {{ old('estado', $entregasDiaria->estado) == 'Entregado' ? 'selected' : '' }}>{{ __('Entregado') }}</option>
                    <option value="Cancelada" {{ old('estado', $entregasDiaria->estado) == 'Cancelada' ? 'selected' : '' }}>{{ __('Cancelada') }}</option>
                </select>
                @error('estado') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">{{ __('Notas del Repartidor') }}</label>
                <textarea name="notas_repartidor" rows="3" class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notas_repartidor', $entregasDiaria->notas_repartidor) }}</textarea>
                @error('notas_repartidor') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>
            <div class="flex gap-4">
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">{{ __('Actualizar') }}</button>
                <a href="{{ route('entregas-diarias.index') }}" class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-400">{{ __('Cancelar') }}</a>
            </div>
        </form>
    </div>
</x-admin-layout>
