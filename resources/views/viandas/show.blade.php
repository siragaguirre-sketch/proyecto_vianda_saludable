<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">{{ $vianda->nombre }}</h2>
                <p class="text-sm text-gray-500 mt-0.5">Detalle completo de la vianda</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('viandas.edit', $vianda) }}" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 text-sm">Editar</a>
                <a href="{{ route('viandas.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 text-sm">Volver</a>
            </div>
        </div>
    </x-slot>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900">Datos de la Vianda</h3>
            <dl class="space-y-3">
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Nombre</dt>
                    <dd class="text-sm text-gray-900 font-medium">{{ $vianda->nombre }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Descripción</dt>
                    <dd class="text-sm text-gray-900">{{ $vianda->descripcion ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Calorías</dt>
                    <dd class="text-sm text-gray-900 font-medium">{{ $vianda->calorias ?? '-' }}</dd>
                </div>
                <div class="flex justify-between py-2 border-b border-gray-100">
                    <dt class="text-sm text-gray-500">Stock Disponible</dt>
                    <dd class="text-sm text-gray-900">
                        @if($vianda->stock_disponible > 0)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-green-50 text-green-700 rounded-full text-xs font-medium">{{ $vianda->stock_disponible }}</span>
                        @else
                            <span class="text-gray-400 text-xs">Sin stock</span>
                        @endif
                    </dd>
                </div>
                <div class="flex justify-between py-2">
                    <dt class="text-sm text-gray-500">Precio Unitario</dt>
                    <dd class="text-sm text-gray-900 font-semibold">${{ number_format($vianda->precio_unitario, 2) }}</dd>
                </div>
            </dl>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-900">Tags Nutricionales</h3>
            @forelse ($vianda->tagsNutricionales as $tag)
                <span class="inline-block px-3 py-1 mr-2 mb-2 text-sm bg-green-100 text-green-700 rounded-full">{{ $tag->nombre }}</span>
            @empty
                <p class="text-gray-400 text-sm">Sin tags asignados.</p>
            @endforelse

            <h3 class="text-lg font-semibold mt-6 mb-4 text-gray-900">Menús donde aparece</h3>
            @forelse ($vianda->menuViandas as $mv)
                <div class="mb-2 p-3 bg-gray-50 rounded-lg text-sm d-flex justify-between">
                    <span class="text-gray-900 font-medium">{{ $mv->menu?->nombre ?? '-' }}</span>
                    <span class="text-gray-500 text-xs ml-2">{{ $mv->dia_semana ?? '-' }} · {{ $mv->tipo_comida ?? '-' }}</span>
                </div>
            @empty
                <p class="text-gray-400 text-sm">Sin menús asociados.</p>
            @endforelse
        </div>
    </div>

    @if($vianda->ingredientes->count() > 0)
    <div class="mt-6 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-semibold mb-4 text-gray-900">Información Nutricional por Ingredientes</h3>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($vianda->total_calorias, 0) }}</p>
                <p class="text-xs text-gray-500 mt-1">Calorías totales</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($vianda->total_proteinas, 1) }}g</p>
                <p class="text-xs text-gray-500 mt-1">Proteínas</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($vianda->total_grasas, 1) }}g</p>
                <p class="text-xs text-gray-500 mt-1">Grasas</p>
            </div>
            <div class="bg-green-50 rounded-lg p-4 text-center">
                <p class="text-2xl font-bold text-gray-900">{{ number_format($vianda->total_carbohidratos, 1) }}g</p>
                <p class="text-xs text-gray-500 mt-1">Carbohidratos</p>
            </div>
        </div>

        <table class="w-full text-sm">
            <thead>
                <tr class="bg-gray-100 text-gray-700 uppercase text-xs tracking-wider">
                    <th class="px-4 py-3 text-left font-semibold">Alimento</th>
                    <th class="px-4 py-3 text-left font-semibold">Cantidad</th>
                    <th class="px-4 py-3 text-right font-semibold">Calorías</th>
                    <th class="px-4 py-3 text-right font-semibold">Proteínas</th>
                    <th class="px-4 py-3 text-right font-semibold">Grasas</th>
                    <th class="px-4 py-3 text-right font-semibold">Carbohidratos</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($vianda->ingredientes as $ing)
                <tr class="hover:bg-green-50/50">
                    <td class="px-4 py-3 text-gray-900">{{ $ing->food_name }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $ing->cantidad }} {{ $ing->unidad }}</td>
                    <td class="px-4 py-3 text-right text-gray-700">{{ $ing->calorias ? number_format($ing->calorias * $ing->cantidad, 0) : '-' }}</td>
                    <td class="px-4 py-3 text-right text-gray-700">{{ $ing->proteinas ? number_format($ing->proteinas * $ing->cantidad, 1) : '-' }}</td>
                    <td class="px-4 py-3 text-right text-gray-700">{{ $ing->grasas ? number_format($ing->grasas * $ing->cantidad, 1) : '-' }}</td>
                    <td class="px-4 py-3 text-right text-gray-700">{{ $ing->carbohidratos ? number_format($ing->carbohidratos * $ing->cantidad, 1) : '-' }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot class="bg-green-50 font-medium">
                <tr>
                    <td class="px-4 py-3 text-gray-900 font-semibold">Totales</td>
                    <td class="px-4 py-3 text-gray-600">{{ $vianda->ingredientes->sum('cantidad') }} porciones</td>
                    <td class="px-4 py-3 text-right text-gray-900 font-semibold">{{ number_format($vianda->total_calorias, 0) }} kcal</td>
                    <td class="px-4 py-3 text-right text-gray-900 font-semibold">{{ number_format($vianda->total_proteinas, 1) }}g</td>
                    <td class="px-4 py-3 text-right text-gray-900 font-semibold">{{ number_format($vianda->total_grasas, 1) }}g</td>
                    <td class="px-4 py-3 text-right text-gray-900 font-semibold">{{ number_format($vianda->total_carbohidratos, 1) }}g</td>
                </tr>
            </tfoot>
        </table>
    </div>
    @endif

    <div class="mt-6">
        <a href="{{ route('viandas.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Volver al listado</a>
    </div>
</x-admin-layout>
