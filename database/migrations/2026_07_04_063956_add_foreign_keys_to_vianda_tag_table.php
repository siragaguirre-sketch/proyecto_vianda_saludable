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
        Schema::table('vianda_tag', function (Blueprint $table) {
            $table->foreign(['tag_id'], 'fk_vt_tag')->references(['id'])->on('tags_nutricionales')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['vianda_id'], 'fk_vt_vianda')->references(['id'])->on('viandas')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vianda_tag', function (Blueprint $table) {
            $table->dropForeign('fk_vt_tag');
            $table->dropForeign('fk_vt_vianda');
        });
    }
};
