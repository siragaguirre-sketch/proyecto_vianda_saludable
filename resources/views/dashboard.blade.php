<x-admin-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-200">Panel de Administración</h2>
    </x-slot>

    <div class="mb-6 p-4 bg-gradient-to-r from-green-500 to-green-700 rounded-lg shadow flex items-center justify-between">
        <div>
            <p class="text-white font-semibold">Vista pública del sitio</p>
            <p class="text-green-100 text-sm">Mirá cómo ven los clientes tu catálogo y planes</p>
        </div>
        <a href="{{ route('publico.inicio') }}" target="_blank" class="px-5 py-2 bg-white text-green-700 rounded-lg font-semibold hover:bg-green-50 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
            Ver sitio público
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <a href="{{ route('personas.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-blue-100 dark:bg-blue-900 rounded-full">
                    <svg class="w-6 h-6 text-blue-600 dark:text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Personas</p>
                    <p class="text-sm text-gray-500">Gestión de personas</p>
                </div>
            </div>
        </a>

        <a href="{{ route('usuarios.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-green-100 dark:bg-green-900 rounded-full">
                    <svg class="w-6 h-6 text-green-600 dark:text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Usuarios</p>
                    <p class="text-sm text-gray-500">Cuentas de acceso</p>
                </div>
            </div>
        </a>

        <a href="{{ route('domicilios-entrega.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-purple-100 dark:bg-purple-900 rounded-full">
                    <svg class="w-6 h-6 text-purple-600 dark:text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Domicilios</p>
                    <p class="text-sm text-gray-500">Direcciones de entrega</p>
                </div>
            </div>
        </a>

        <a href="{{ route('planes-suscripcion.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-teal-100 dark:bg-teal-900 rounded-full">
                    <svg class="w-6 h-6 text-teal-600 dark:text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Planes</p>
                    <p class="text-sm text-gray-500">Planes de suscripción</p>
                </div>
            </div>
        </a>

        <a href="{{ route('suscripciones-usuarios.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-orange-100 dark:bg-orange-900 rounded-full">
                    <svg class="w-6 h-6 text-orange-600 dark:text-orange-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Suscripciones</p>
                    <p class="text-sm text-gray-500">Suscripciones activas</p>
                </div>
            </div>
        </a>

        <a href="{{ route('pagos.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-pink-100 dark:bg-pink-900 rounded-full">
                    <svg class="w-6 h-6 text-pink-600 dark:text-pink-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Pagos</p>
                    <p class="text-sm text-gray-500">Registro de pagos</p>
                </div>
            </div>
        </a>

        <a href="{{ route('menus.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-indigo-100 dark:bg-indigo-900 rounded-full">
                    <svg class="w-6 h-6 text-indigo-600 dark:text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Menús</p>
                    <p class="text-sm text-gray-500">Menús semanales</p>
                </div>
            </div>
        </a>

        <a href="{{ route('viandas.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-red-100 dark:bg-red-900 rounded-full">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Viandas</p>
                    <p class="text-sm text-gray-500">Catálogo de comidas</p>
                </div>
            </div>
        </a>

        <a href="{{ route('tags-nutricionales.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Tags</p>
                    <p class="text-sm text-gray-500">Tags nutricionales</p>
                </div>
            </div>
        </a>

        <a href="{{ route('amazon.productos') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-yellow-100 dark:bg-yellow-900 rounded-full">
                    <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Amazon</p>
                    <p class="text-sm text-gray-500">Productos relacionados</p>
                </div>
            </div>
        </a>

        <a href="{{ route('entregas-diarias.index') }}" class="p-6 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-md transition">
            <div class="flex items-center gap-4">
                <div class="p-3 bg-cyan-100 dark:bg-cyan-900 rounded-full">
                    <svg class="w-6 h-6 text-cyan-600 dark:text-cyan-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <div>
                    <p class="text-lg font-semibold text-gray-800 dark:text-gray-200">Entregas</p>
                    <p class="text-sm text-gray-500">Entregas diarias</p>
                </div>
            </div>
        </a>
    </div>
</x-admin-layout>
