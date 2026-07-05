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
        Schema::table('preferencias_usuario', function (Blueprint $table) {
            $table->foreign(['persona_id'], 'fk_pref_persona')->references(['id'])->on('personas')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['tag_id'], 'fk_pref_tag')->references(['id'])->on('tags_nutricionales')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('preferencias_usuario', function (Blueprint $table) {
            $table->dropForeign('fk_pref_persona');
            $table->dropForeign('fk_pref_tag');
        });
    }
};
