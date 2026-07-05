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
        Schema::create('domicilios_entrega', function (Blueprint $table) {
            $table->integer('id', true);
            $table->integer('persona_id')->index('fk_domicilios_personas');
            $table->string('calle', 150);
            $table->string('numero', 10);
            $table->string('piso_depto', 20)->nullable();
            $table->string('localidad', 100);
            $table->text('indicaciones')->nullable();
            $table->boolean('es_principal')->nullable()->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domicilios_entrega');
    }
};
