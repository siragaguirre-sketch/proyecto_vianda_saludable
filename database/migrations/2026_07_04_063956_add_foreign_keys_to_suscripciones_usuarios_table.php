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
        Schema::table('suscripciones_usuarios', function (Blueprint $table) {
            $table->foreign(['plan_id'], 'fk_su_plan')->references(['id'])->on('planes_suscripcion')->onUpdate('restrict')->onDelete('restrict');
            $table->foreign(['usuario_id'], 'fk_su_usuario')->references(['id'])->on('usuarios')->onUpdate('restrict')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suscripciones_usuarios', function (Blueprint $table) {
            $table->dropForeign('fk_su_plan');
            $table->dropForeign('fk_su_usuario');
        });
    }
};
