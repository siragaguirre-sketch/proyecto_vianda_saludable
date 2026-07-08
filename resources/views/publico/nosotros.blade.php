@extends('publico.layouts.publico')
@section('titulo', 'Nosotros')

@section('contenido')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="text-center mb-12">
        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full uppercase tracking-wider">Quiénes somos</span>
        <h1 class="text-4xl font-bold text-gray-900 mt-4">Acerca de Nosotros</h1>
        <div class="w-16 h-1 bg-green-500 mx-auto mt-4 rounded-full"></div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 md:p-10 mb-8">
        <p class="text-lg text-gray-600 leading-relaxed">
            En <strong class="text-green-700">LiteFood</strong>, creemos que comer bien no debería ser un sacrificio ni un dolor de cabeza. Nacimos con el propósito de simplificar tu día a día, llevando a tu mesa viandas saludables, equilibradas y llenas de sabor, diseñadas especialmente para quienes buscan cuidar su cuerpo sin renunciar al placer de la buena comida.
        </p>
        <p class="text-lg text-gray-600 leading-relaxed mt-4">
            Sabemos que el ritmo de la vida actual a veces complica mantener buenos hábitos. Por eso, nos encargamos de la planificación, la selección de ingredientes frescos y la cocina, para que vos solo tengas que preocuparte por disfrutar y sentirte bien.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Nuestra Misión</h2>
            <p class="text-green-600 font-medium text-sm mb-4">Alimentar tu bienestar cada día.</p>
            <p class="text-gray-600 leading-relaxed">
                Nuestra misión es transformar la alimentación diaria en una experiencia práctica, nutritiva y deliciosa. Nos comprometemos a elaborar viandas de alta calidad, utilizando ingredientes frescos y naturales, para ayudarte a alcanzar tus objetivos de salud y bienestar, optimizando tu tiempo y mejorando tu calidad de vida. Con la información nutricional detallada que cada plato muestra.
            </p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Nuestra Visión</h2>
            <p class="text-green-600 font-medium text-sm mb-4">Ser el aliado número uno en nutrición y practicidad.</p>
            <p class="text-gray-600 leading-relaxed">
                Nos proyectamos como la empresa líder y de referencia en el mercado de viandas saludables, reconocidos no solo por la excelencia y el sabor de nuestros platos, sino también por nuestro impacto positivo en el estilo de vida de las personas. Aspiramos a expandir nuestra comunidad, inspirando un cambio sostenible hacia una alimentación más consciente y accesible para todos.
            </p>
        </div>
    </div>

    <div class="text-center mb-16">
        <span class="inline-block px-3 py-1 bg-green-100 text-green-700 text-xs font-semibold rounded-full uppercase tracking-wider">El equipo</span>
        <h2 class="text-3xl font-bold text-gray-900 mt-4">Nuestro equipo</h2>
        <div class="w-12 h-0.5 bg-green-500 mx-auto mt-3 rounded-full"></div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-green-200 transition-all group">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md shadow-green-200 group-hover:scale-105 transition-transform">
                <span class="text-2xl font-bold text-white">SA</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Sira Aguirre</h3>
            <p class="text-sm text-gray-500 mt-1">Frontend Developer</p>
            <div class="w-8 h-0.5 bg-green-200 mx-auto mt-3 rounded-full"></div>
            <p class="text-xs text-gray-400 mt-3">Encargada de la interfaz y experiencia de usuario.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-green-200 transition-all group">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md shadow-green-200 group-hover:scale-105 transition-transform">
                <span class="text-2xl font-bold text-white">GC</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Cislaghi Gabriel</h3>
            <p class="text-sm text-gray-500 mt-1">Backend Developer</p>
            <div class="w-8 h-0.5 bg-green-200 mx-auto mt-3 rounded-full"></div>
            <p class="text-xs text-gray-400 mt-3">Responsable de la lógica del servidor y APIs.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-green-200 transition-all group">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md shadow-green-200 group-hover:scale-105 transition-transform">
                <span class="text-2xl font-bold text-white">GS</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Garcia Santiago</h3>
            <p class="text-sm text-gray-500 mt-1">Database Developer</p>
            <div class="w-8 h-0.5 bg-green-200 mx-auto mt-3 rounded-full"></div>
            <p class="text-xs text-gray-400 mt-3">Diseño y administración de la base de datos.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 text-center hover:shadow-md hover:border-green-200 transition-all group">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 shadow-md shadow-green-200 group-hover:scale-105 transition-transform">
                <span class="text-2xl font-bold text-white">MP</span>
            </div>
            <h3 class="text-lg font-bold text-gray-900">Molina Patricia</h3>
            <p class="text-sm text-gray-500 mt-1">Documentación</p>
            <div class="w-8 h-0.5 bg-green-200 mx-auto mt-3 rounded-full"></div>
            <p class="text-xs text-gray-400 mt-3">Encargada de la documentación del proyecto.</p>
        </div>
    </div>

    <div class="text-center">
        <a href="{{ route('publico.registro') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-green-600 text-white rounded-xl font-semibold hover:bg-green-700 shadow-sm transition">
            Comenzá hoy
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
        </a>
    </div>
</div>
@endsection
