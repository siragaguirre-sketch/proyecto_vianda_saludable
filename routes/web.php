<?php

use App\Http\Controllers\DomicilioEntregaController;
use App\Http\Controllers\EntregaDiariaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PersonaController;
use App\Http\Controllers\PlanSuscripcionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SuscripcionUsuarioController;
use App\Http\Controllers\TagNutricionalController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ViandaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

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
});

require __DIR__.'/auth.php';
