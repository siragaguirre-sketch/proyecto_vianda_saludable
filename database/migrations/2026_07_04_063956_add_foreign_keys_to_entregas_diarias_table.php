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
        Schema::table('entregas_diarias', function (Blueprint $table) {
            $table->foreign(['domicilio_id'], 'fk_ed_domicilio')->references(['id'])->on('domicilios_entrega')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['suscripcion_id'], 'fk_ed_suscripcion')->references(['id'])->on('suscripciones_usuarios')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['vianda_id'], 'fk_ed_vianda')->references(['id'])->on('viandas')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('entregas_diarias', function (Blueprint $table) {
            $table->dropForeign('fk_ed_domicilio');
            $table->dropForeign('fk_ed_suscripcion');
            $table->dropForeign('fk_ed_vianda');
        });
    }
};
