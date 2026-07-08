<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', config('app.name')) - LiteFood🍃</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-50 text-gray-800">
    <nav class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-brand-600 rounded-full flex items-center justify-center text-white font-bold text-lg text-sm">LF</div>
                    <span class="text-xl font-bold text-brand-800">LiteFood🍃</span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('publico.inicio') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600">Inicio</a>
                    <a href="{{ route('publico.nosotros') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600">Nosotros</a>
                    <a href="{{ route('publico.catalogo') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600">Catálogo</a>
                    <a href="{{ route('publico.registro') }}" class="text-sm font-medium text-gray-600 hover:text-brand-600">Quiero contratar</a>
                    @auth
                        @if (Auth::user()->email === 'admin@viandas.com')
                            <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Admin</a>
                        @else
                            <a href="{{ route('publico.mi-cuenta') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Mi Cuenta</a>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-medium hover:bg-brand-700">Ingresar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer class="bg-white border-t border-gray-200 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} LiteFood🍃. Comida casera y nutritiva para tu día a día.</p>
        </div>
    </footer>
    @livewireScripts
</body>
</html>