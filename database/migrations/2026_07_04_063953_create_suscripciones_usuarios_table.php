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
        Schema::create('suscripciones_usuarios', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('usuario_id')->index('fk_su_usuario');
            $table->integer('plan_id')->index('fk_su_plan');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->enum('estado', ['Activa', 'Pausada', 'Cancelada', 'Vencida'])->nullable()->default('Activa');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suscripciones_usuarios');
    }
};
