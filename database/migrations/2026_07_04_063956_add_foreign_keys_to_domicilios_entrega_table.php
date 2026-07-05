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
        Schema::table('domicilios_entrega', function (Blueprint $table) {
            $table->foreign(['persona_id'], 'fk_domicilios_personas')->references(['id'])->on('personas')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('domicilios_entrega', function (Blueprint $table) {
            $table->dropForeign('fk_domicilios_personas');
        });
    }
};
