<?php

use App\Http\Controllers\DomicilioEntregaController;
use App\Http\Controllers\EntregaDiariaController;
use App\Http\Controllers\InteresadoController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PlanSuscripcionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicoController;
use App\Http\Controllers\SuscripcionUsuarioController;
use App\Http\Controllers\TagNutricionalController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ViandaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicoController::class, 'inicio'])->name('publico.inicio');
Route::get('/catalogo', [PublicoController::class, 'catalogo'])->name('publico.catalogo');
Route::get('/menu/{menu}', [PublicoController::class, 'menu'])->name('publico.menu');
Route::get('/nosotros', [PublicoController::class, 'nosotros'])->name('publico.nosotros');
Route::get('/contratar', [PublicoController::class, 'registro'])->name('publico.registro');
Route::post('/contratar', [PublicoController::class, 'registrarInteres'])->name('publico.registrar-interes');

Route::get('/dashboard', function () {
    if (Auth::user()->email !== 'admin@viandas.com') {
        return redirect()->route('publico.mi-cuenta');
    }
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::get('/mi-cuenta', [PublicoController::class, 'miCuenta'])->middleware(['auth'])->name('publico.mi-cuenta');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('personas', PersonaController::class);
    Route::resource('usuarios', UsuarioController::class);
    Route::resource('domicilios-entrega', DomicilioEntregaController::class)->parameters(['domicilios-entrega' => 'domicilioEntrega']);
    Route::resource('planes-suscripcion', PlanSuscripcionController::class)->parameters(['planes-suscripcion' => 'planSuscripcion']);
    Route::resource('suscripciones-usuarios', SuscripcionUsuarioController::class)->parameters(['suscripciones-usuarios' => 'suscripcionesUsuario']);
    Route::resource('pagos', PagoController::class);
    Route::resource('menus', MenuController::class);
    Route::resource('viandas', ViandaController::class);
    Route::resource('tags-nutricionales', TagNutricionalController::class)->parameters(['tags-nutricionales' => 'tagNutricional']);
    Route::resource('entregas-diarias', EntregaDiariaController::class)->parameters(['entregas-diarias' => 'entregasDiaria']);
    Route::resource('interesados', InteresadoController::class)->only(['index', 'show']);
    Route::patch('interesados/{interesado}/aceptar', [InteresadoController::class, 'aceptar'])->name('interesados.aceptar');
    Route::patch('interesados/{interesado}/rechazar', [InteresadoController::class, 'rechazar'])->name('interesados.rechazar');

    Route::get('/nutricion/buscar-json', [App\Http\Controllers\NutricionController::class, 'buscarJson'])->name('nutricion.buscar-json');
});

require __DIR__.'/auth.php';
