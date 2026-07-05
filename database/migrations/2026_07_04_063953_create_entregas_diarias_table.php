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
        Schema::create('entregas_diarias', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('suscripcion_id')->index('fk_ed_suscripcion');
            $table->integer('vianda_id')->index('fk_ed_vianda');
            $table->integer('domicilio_id')->index('fk_ed_domicilio');
            $table->date('fecha_entrega');
            $table->enum('bloque_horario', ['Mañana (09:00 - 12:00)', 'Mediodía (12:00 - 14:00)', 'Tarde (19:00 - 21:00)'])->nullable();
            $table->enum('estado', ['Pendiente', 'En Cocina', 'En Reparto', 'Entregado', 'Cancelado', 'Ausente'])->nullable()->default('Pendiente');
            $table->string('notas_repartidor')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('entregas_diarias');
    }
};
