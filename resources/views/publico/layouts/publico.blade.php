<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', config('app.name')) - Viandas Saludables</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-green-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">
    <nav class="bg-white dark:bg-gray-800 shadow-sm border-b border-green-200 dark:border-green-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-600 rounded-full flex items-center justify-center text-white font-bold text-lg">V</div>
                    <span class="text-xl font-bold text-green-700 dark:text-green-400">Viandas Saludables</span>
                </div>
                <div class="flex items-center gap-6">
                    <a href="{{ route('publico.inicio') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-green-600">Inicio</a>
                    <a href="{{ route('publico.catalogo') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-green-600">Catálogo</a>
                    <a href="{{ route('publico.registro') }}" class="text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-green-600">Quiero contratar</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">Admin</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 bg-green-600 text-white rounded-lg text-sm hover:bg-green-700">Ingresar</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        @yield('contenido')
    </main>

    <footer class="bg-white dark:bg-gray-800 border-t border-green-200 dark:border-green-800 py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 text-center text-sm text-gray-500 dark:text-gray-400">
            <p>&copy; {{ date('Y') }} Viandas Saludables. Comida casera y nutritiva para tu día a día.</p>
        </div>
    </footer>
</body>
</html>
