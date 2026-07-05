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
        Schema::create('preferencias_usuario', function (Blueprint $table) {
            $table->integer('persona_id');
            $table->integer('tag_id')->index('fk_pref_tag');
            $table->enum('tipo_preferencia', ['Excluir', 'Preferir'])->nullable()->default('Excluir');

            $table->primary(['persona_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('preferencias_usuario');
    }
};
