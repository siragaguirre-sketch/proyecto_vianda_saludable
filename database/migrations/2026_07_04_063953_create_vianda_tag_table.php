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
        Schema::create('vianda_tag', function (Blueprint $table) {
            $table->integer('vianda_id');
            $table->integer('tag_id')->index('fk_vt_tag');

            $table->primary(['vianda_id', 'tag_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vianda_tag');
    }
};
