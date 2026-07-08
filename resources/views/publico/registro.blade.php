@extends('publico.layouts.publico')
@section('titulo', 'Quiero contratar')

@section('contenido')
<div class="max-w-3xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-2">Quiero contratar el servicio</h1>
    <p class="text-gray-500 dark:text-gray-400 mb-8">Completá el formulario y te contactaremos para coordinar tu suscripción</p>

    @if (session('success'))
        <div class="mb-6 px-4 py-3 bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-700 dark:text-green-300 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-md p-8 border border-green-100 dark:border-green-900">
        <form action="{{ route('publico.registrar-interes') }}" method="POST" class="space-y-5">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nombre</label>
                    <input type="text" name="nombre" value="{{ old('nombre') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Apellido</label>
                    <input type="text" name="apellido" value="{{ old('apellido') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    @error('apellido') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Teléfono</label>
                    <input type="text" name="telefono" value="{{ old('telefono') }}" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Plan de interés <span class="text-red-500">*</span></label>
                <select name="plan_id" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">
                    <option value="">Seleccionar plan</option>
                    @foreach ($planes as $plan)
                        <option value="{{ $plan->id }}" {{ old('plan_id', request('plan_id')) == $plan->id ? 'selected' : '' }}>
                            {{ $plan->nombre }} - ${{ number_format($plan->precio, 2) }} ({{ $plan->cantidad_viandas }} viandas c/{{ $plan->frecuencia_dias }} días)
                        </option>
                    @endforeach
                </select>
                @error('plan_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-3">Elegí tu menú semanal <span class="text-red-500">*</span></label>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                    @foreach ($menus as $menu)
                        <label class="relative flex items-start p-4 rounded-xl border-2 cursor-pointer transition-all
                            {{ old('menu_id') == $menu->id ? 'border-green-500 bg-green-50' : 'border-gray-200 bg-white hover:border-green-300 hover:bg-green-50/50' }}">
                            <input type="radio" name="menu_id" value="{{ $menu->id }}"
                                {{ old('menu_id') == $menu->id ? 'checked' : '' }}
                                required
                                class="mt-0.5 text-green-600 focus:ring-green-500">
                            <div class="ml-3 flex-1">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-semibold text-gray-900">{{ $menu->nombre }}</span>
                                    <span class="text-xs text-gray-400">{{ $menu->viandas_count }} viandas</span>
                                </div>
                                @if ($menu->descripcion)
                                    <p class="text-xs text-gray-500 mt-0.5 line-clamp-2">{{ $menu->descripcion }}</p>
                                @endif
                            </div>
                        </label>
                    @endforeach
                </div>
                @error('menu_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Mensaje o consulta</label>
                <textarea name="mensaje" rows="3" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('mensaje') }}</textarea>
                @error('mensaje') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
            </div>

            <livewire:metodo-pago-form />

            <button type="submit" class="w-full px-6 py-3 bg-green-600 text-white rounded-lg font-semibold hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                Enviar solicitud
            </button>
        </form>
    </div>
</div>
@endsection
