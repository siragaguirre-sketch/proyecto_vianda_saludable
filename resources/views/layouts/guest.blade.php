<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 relative"
             style="background-image: linear-gradient(135deg, rgba(255,255,255,0.40) 0%, rgba(255,255,255,0.20) 100%), url('https://images.unsplash.com/photo-1540189549336-e6e99c3679fe?w=1600&q=100'); background-size: cover; background-position: center;">
            <div class="mb-6 text-center relative z-10">
                <a href="/" class="inline-flex flex-col items-center gap-2">
                    <span class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center shadow-lg shadow-green-200 ring-4 ring-green-100">
                        <svg class="w-9 h-9 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                    </span>
                    <span class="text-2xl font-bold text-green-800 tracking-tight">LiteFood</span>
                    <span class="text-xs text-green-500 font-medium -mt-1">Panel de administración</span>
                </a>
            </div>

            <div class="w-full sm:max-w-md mt-2 px-8 py-8 bg-white shadow-xl shadow-green-100/50 rounded-2xl border-2 border-green-200 relative z-10">
                {{ $slot }}
            </div>

            <p class="mt-6 text-xs text-gray-400 relative z-10">
                &copy; {{ date('Y') }} LiteFood. Todos los derechos reservados.
            </p>
        </div>
    </body>
</html>
