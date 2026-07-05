<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagos', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('suscripcion_id')->index('fk_pagos_suscripcion');
            $table->decimal('monto', 10);
            $table->timestamp('fecha_pago')->useCurrent();
            $table->enum('metodo_pago', ['MercadoPago', 'Transferencia', 'Efectivo', 'Tarjeta de Crédito']);
            $table->enum('estado_pago', ['Aprobado', 'Pendiente', 'Rechazado'])->nullable()->default('Pendiente');
            $table->string('transaccion_externa_id', 100)->nullable();
            $table->string('comprobante_url')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
