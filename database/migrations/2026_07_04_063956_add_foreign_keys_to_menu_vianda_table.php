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
        Schema::table('menu_vianda', function (Blueprint $table) {
            $table->foreign(['menu_id'], 'fk_mv_menu')->references(['id'])->on('menus')->onUpdate('restrict')->onDelete('cascade');
            $table->foreign(['vianda_id'], 'fk_mv_vianda')->references(['id'])->on('viandas')->onUpdate('restrict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_vianda', function (Blueprint $table) {
            $table->dropForeign('fk_mv_menu');
            $table->dropForeign('fk_mv_vianda');
        });
    }
};
