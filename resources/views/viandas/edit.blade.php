<x-admin-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-900">Editar Vianda</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $vianda->nombre }}</p>
            </div>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <form action="{{ route('viandas.update', $vianda) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Datos básicos</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nombre</label>
                        <input type="text" name="nombre" value="{{ old('nombre', $vianda->nombre) }}" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        @error('nombre') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Precio Unitario</label>
                        <input type="number" name="precio_unitario" value="{{ old('precio_unitario', $vianda->precio_unitario) }}" step="0.01" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        @error('precio_unitario') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Calorías</label>
                        <input type="number" name="calorias" value="{{ old('calorias', $vianda->calorias) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        @error('calorias') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Stock Disponible</label>
                        <input type="number" name="stock_disponible" value="{{ old('stock_disponible', $vianda->stock_disponible) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        @error('stock_disponible') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Descripción</label>
                    <textarea name="descripcion" rows="3" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">{{ old('descripcion', $vianda->descripcion) }}</textarea>
                    @error('descripcion') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tags Nutricionales</label>
                    <select name="tags[]" multiple class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500">
                        @foreach ($tags as $tag)
                            <option value="{{ $tag->id }}" {{ collect(old('tags', $vianda->tagsNutricionales->pluck('id')->toArray()))->contains($tag->id) ? 'selected' : '' }}>{{ $tag->nombre }}</option>
                        @endforeach
                    </select>
                    @error('tags') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 space-y-4">
                <h3 class="text-lg font-semibold text-gray-900">Ingredientes (FatSecret)</h3>
                <p class="text-sm text-gray-500">Buscá alimentos en la base de datos de FatSecret para asociarlos como ingredientes de esta vianda.</p>

                <div class="flex gap-2">
                    <input type="text" id="buscar-ingrediente" placeholder="Ej: pollo, arroz, ensalada..." class="flex-1 rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 text-sm">
                    <button type="button" id="btn-buscar" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 text-sm">Buscar</button>
                </div>

                <div id="resultados-busqueda" class="hidden space-y-2 max-h-60 overflow-y-auto border border-gray-200 rounded-lg p-2"></div>

                <div id="sin-credenciales" class="hidden p-4 bg-amber-50 border border-amber-200 rounded-lg text-sm text-amber-800">
                    FatSecret no está configurado. Agregá <code class="bg-amber-100 px-1 rounded">FATSECRET_CLIENT_ID</code> y <code class="bg-amber-100 px-1 rounded">FATSECRET_CLIENT_SECRET</code> en tu <code class="bg-amber-100 px-1 rounded">.env</code> para buscar ingredientes.
                </div>

                <div id="lista-ingredientes" class="hidden">
                    <h4 class="text-sm font-semibold text-gray-700">Ingredientes seleccionados</h4>
                    <table class="w-full text-sm mt-2">
                        <thead>
                            <tr class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wider">
                                <th class="px-3 py-2 text-left font-semibold">Alimento</th>
                                <th class="px-3 py-2 text-left font-semibold">Calorías</th>
                                <th class="px-3 py-2 text-left font-semibold">Proteínas</th>
                                <th class="px-3 py-2 text-left font-semibold">Grasas</th>
                                <th class="px-3 py-2 text-left font-semibold">Carbos</th>
                                <th class="px-3 py-2 text-left font-semibold">Cantidad</th>
                                <th class="px-3 py-2 text-right font-semibold"></th>
                            </tr>
                        </thead>
                        <tbody id="tabla-ingredientes-body" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>
            </div>

            <div class="flex gap-4">
                <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">Actualizar</button>
                <a href="{{ route('viandas.index') }}" class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400">Cancelar</a>
            </div>
        </form>
    </div>
</x-admin-layout>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inputBuscar = document.getElementById('buscar-ingrediente');
    const btnBuscar = document.getElementById('btn-buscar');
    const resultadosDiv = document.getElementById('resultados-busqueda');
    const tablaBody = document.getElementById('tabla-ingredientes-body');
    const listaIngredientes = document.getElementById('lista-ingredientes');
    const sinCredenciales = document.getElementById('sin-credenciales');
    let ingredientes = [];

    @if($vianda->ingredientes->count() > 0)
        ingredientes = [
            @foreach($vianda->ingredientes as $ing)
                {
                    food_id: '{{ $ing->food_id }}',
                    food_name: '{{ $ing->food_name }}',
                    calorias: {{ $ing->calorias ?? 0 }},
                    proteinas: {{ $ing->proteinas ?? 0 }},
                    grasas: {{ $ing->grasas ?? 0 }},
                    carbohidratos: {{ $ing->carbohidratos ?? 0 }},
                    cantidad: {{ $ing->cantidad }},
                    unidad: '{{ $ing->unidad }}',
                },
            @endforeach
        ];
        renderIngredientes();
    @endif

    function buscar() {
        const q = inputBuscar.value.trim();
        if (q.length < 2) return;
        resultadosDiv.classList.remove('hidden');
        resultadosDiv.innerHTML = '<p class="text-gray-400 text-sm p-2">Buscando...</p>';
        sinCredenciales.classList.add('hidden');

        fetch('{{ route("nutricion.buscar-json") }}?q=' + encodeURIComponent(q))
            .then(r => {
                if (!r.ok) throw new Error('Error en la búsqueda');
                return r.json();
            })
            .then(data => {
                if (data.error) {
                    if (data.error.includes('configuradas')) {
                        resultadosDiv.classList.add('hidden');
                        sinCredenciales.classList.remove('hidden');
                        sinCredenciales.textContent = data.error;
                    } else {
                        resultadosDiv.innerHTML = '<p class="text-red-500 text-sm p-2">' + data.error + '</p>';
                    }
                    return;
                }
                if (!data.results || data.results.length === 0) {
                    resultadosDiv.innerHTML = '<p class="text-gray-400 text-sm p-2">Sin resultados para "' + q + '"</p>';
                    return;
                }
                let html = '';
                data.results.forEach(item => {
                    const cal = item.calories || '0';
                    html += '<div class="flex items-center justify-between p-2 hover:bg-green-50 rounded-lg border border-gray-100">' +
                        '<div class="flex-1 min-w-0">' +
                            '<p class="text-sm font-medium text-gray-900 truncate">' + item.name + '</p>' +
                            '<p class="text-xs text-gray-500">' + cal + ' kcal' +
                            (item.brand ? ' · ' + item.brand : '') + '</p>' +
                        '</div>' +
                        '<button type="button" onclick="window.agregarIngrediente(\'' + item.id + '\', \'' + item.name.replace(/'/g, "\\'") + '\', ' + (item.calories || 0) + ', ' + (item.protein || 0) + ', ' + (item.fat || 0) + ', ' + (item.carbs || 0) + ')" class="ml-2 px-3 py-1 text-xs bg-green-100 text-green-700 rounded-lg hover:bg-green-200 whitespace-nowrap">+ Agregar</button>' +
                    '</div>';
                });
                resultadosDiv.innerHTML = html;
            })
            .catch(err => {
                resultadosDiv.innerHTML = '<p class="text-red-500 text-sm p-2">Error al buscar: ' + err.message + '</p>';
            });
    }

    btnBuscar.addEventListener('click', buscar);
    inputBuscar.addEventListener('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); buscar(); }
    });

    window.agregarIngrediente = function (foodId, foodName, calorias, proteinas, grasas, carbohidratos) {
        const exists = ingredientes.some(i => i.food_id === foodId);
        if (exists) return;

        ingredientes.push({
            food_id: foodId,
            food_name: foodName,
            calorias: calorias,
            proteinas: proteinas,
            grasas: grasas,
            carbohidratos: carbohidratos,
            cantidad: 1,
            unidad: 'porción',
        });
        renderIngredientes();
        resultadosDiv.classList.add('hidden');
        inputBuscar.value = '';
    };

    window.eliminarIngrediente = function (index) {
        ingredientes.splice(index, 1);
        renderIngredientes();
    };

    window.cambiarCantidad = function (index, value) {
        ingredientes[index].cantidad = parseFloat(value) || 0;
    };

    function renderIngredientes() {
        if (ingredientes.length === 0) {
            listaIngredientes.classList.add('hidden');
            return;
        }
        listaIngredientes.classList.remove('hidden');
        let html = '';
        ingredientes.forEach((ing, i) => {
            html += '<tr class="hover:bg-green-50/50">' +
                '<td class="px-3 py-2 text-gray-900">' + ing.food_name + '</td>' +
                '<td class="px-3 py-2 text-gray-600">' + (ing.calorias ? Math.round(ing.calorias * ing.cantidad) : '-') + ' kcal</td>' +
                '<td class="px-3 py-2 text-gray-600">' + (ing.proteinas ? (ing.proteinas * ing.cantidad).toFixed(1) : '-') + 'g</td>' +
                '<td class="px-3 py-2 text-gray-600">' + (ing.grasas ? (ing.grasas * ing.cantidad).toFixed(1) : '-') + 'g</td>' +
                '<td class="px-3 py-2 text-gray-600">' + (ing.carbohidratos ? (ing.carbohidratos * ing.cantidad).toFixed(1) : '-') + 'g</td>' +
                '<td class="px-3 py-2">' +
                    '<input type="number" min="0" step="0.5" value="' + ing.cantidad + '" onchange="window.cambiarCantidad(' + i + ', this.value)" class="w-16 text-sm border-gray-200 rounded focus:border-green-500 focus:ring-green-500">' +
                    '<input type="hidden" name="ingredientes[' + i + '][food_id]" value="' + ing.food_id + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][food_name]" value="' + ing.food_name + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][calorias]" value="' + ing.calorias + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][proteinas]" value="' + ing.proteinas + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][grasas]" value="' + ing.grasas + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][carbohidratos]" value="' + ing.carbohidratos + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][cantidad]" value="' + ing.cantidad + '">' +
                    '<input type="hidden" name="ingredientes[' + i + '][unidad]" value="' + ing.unidad + '">' +
                '</td>' +
                '<td class="px-3 py-2 text-right">' +
                    '<button type="button" onclick="window.eliminarIngrediente(' + i + ')" class="p-1 text-red-500 hover:bg-red-50 rounded" title="Eliminar">' +
                        '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>' +
                    '</button>' +
                '</td>' +
            '</tr>';
        });
        tablaBody.innerHTML = html;
    }
});
</script>
