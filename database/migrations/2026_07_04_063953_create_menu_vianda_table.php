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
        Schema::create('menu_vianda', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('menu_id')->index('fk_mv_menu');
            $table->integer('vianda_id')->index('fk_mv_vianda');
            $table->enum('dia_semana', ['Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado', 'Domingo']);
            $table->enum('tipo_comida', ['Almuerzo', 'Cena'])->nullable()->default('Almuerzo');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_vianda');
    }
};
