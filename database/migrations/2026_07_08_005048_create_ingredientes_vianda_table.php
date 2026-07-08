<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredientes_vianda', function (Blueprint $table) {
            $table->id();
            $table->integer('vianda_id')->index();
            $table->string('food_id', 50);
            $table->string('food_name', 200);
            $table->decimal('calorias', 8, 2)->nullable();
            $table->decimal('proteinas', 8, 2)->nullable();
            $table->decimal('grasas', 8, 2)->nullable();
            $table->decimal('carbohidratos', 8, 2)->nullable();
            $table->decimal('cantidad', 8, 2)->default(1);
            $table->string('unidad', 50)->nullable()->default('porción');

            $table->foreign('vianda_id')->references('id')->on('viandas')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredientes_vianda');
    }
};
