@extends('publico.layouts.publico')
@section('titulo', 'Mi Cuenta')

@section('contenido')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Mi Cuenta</h1>
            <p class="text-gray-500 mt-1">{{ $interesado->nombre ?? $user->name }} {{ $interesado->apellido ?? '' }}</p>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="px-4 py-2 text-sm text-gray-600 hover:text-red-600 border border-gray-200 rounded-lg hover:border-red-200 transition-colors">Cerrar sesión</button>
        </form>
    </div>

    @if ($interesado?->plan)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Plan</h2>
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-emerald-600">{{ $interesado->plan->nombre }}</h3>
                    <p class="text-sm text-gray-500 mt-1">{{ $interesado->plan->cantidad_viandas }} viandas cada {{ $interesado->plan->frecuencia_dias }} días</p>
                </div>
                <p class="text-2xl font-bold text-gray-900">${{ number_format($interesado->plan->precio, 2) }}</p>
            </div>
        </div>
    @endif

    @if ($interesado?->menu)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
            <h2 class="text-lg font-bold text-gray-900 mb-4">Menú Seleccionado</h2>
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-xl font-bold text-emerald-600">{{ $interesado->menu->nombre }}</h3>
                    @if ($interesado->menu->descripcion)
                        <p class="text-sm text-gray-500 mt-1">{{ $interesado->menu->descripcion }}</p>
                    @endif
                </div>
                <a href="{{ route('publico.menu', $interesado->menu) }}" class="text-sm font-semibold text-emerald-600 hover:text-emerald-700">Ver detalle →</a>
            </div>
        </div>
    @endif

    @if ($suscripciones->count())
        @foreach ($suscripciones as $suscripcion)
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 mb-6">
                <h2 class="text-lg font-bold text-gray-900 mb-4">Suscripción</h2>
                <div class="flex items-center justify-between mb-3">
                    <div>
                        <p class="text-sm text-gray-500">
                            {{ $suscripcion->fecha_inicio?->format('d/m/Y') ?? '—' }} al {{ $suscripcion->fecha_fin?->format('d/m/Y') ?? 'Indefinido' }}
                        </p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if ($suscripcion->estado === 'activa' || $suscripcion->estado === 'activo') bg-green-50 text-green-700
                        @else bg-gray-50 text-gray-500 @endif">
                        {{ ucfirst($suscripcion->estado ?? 'pendiente') }}
                    </span>
                </div>

                @if ($suscripcion->entregasDiarias->count())
                    <div class="border-t border-gray-100 pt-4 mt-4">
                        <h3 class="text-sm font-semibold text-gray-900 mb-3">Menú</h3>
                        <div class="space-y-2">
                            @php $diasAgrupados = $suscripcion->entregasDiarias->groupBy('fecha_entrega'); @endphp
                            @foreach ($diasAgrupados as $fecha => $entregas)
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <p class="text-xs font-medium text-gray-500 mb-2">{{ \Carbon\Carbon::parse($fecha)->locale('es')->isoFormat('dddd D [de] MMMM') }}</p>
                                    <div class="space-y-1.5">
                                        @foreach ($entregas as $entrega)
                                            <div class="flex items-center justify-between">
                                                <span class="text-sm text-gray-800">{{ $entrega->vianda->nombre ?? 'Vianda' }}</span>
                                                @if ($entrega->vianda?->calorias)
                                                    <span class="text-xs text-gray-400">{{ $entrega->vianda->calorias }} kcal</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endforeach
    @elseif ($interesado)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <p class="text-gray-500">Tu solicitud está {{ $interesado->estado ?? 'pendiente' }}. Cuando sea aceptada verás tu suscripción acá.</p>
        </div>
    @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center">
            <p class="text-gray-500">No tenés una solicitud registrada.</p>
            <a href="{{ route('publico.registro') }}" class="mt-3 inline-block text-sm font-semibold text-emerald-600 hover:text-emerald-700">Quiero contratar un plan</a>
        </div>
    @endif
</div>
@endsection
