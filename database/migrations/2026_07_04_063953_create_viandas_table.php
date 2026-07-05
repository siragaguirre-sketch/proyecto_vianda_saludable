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
        Schema::create('viandas', function (Blueprint $table) {
            $table->integer('id', true);
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->integer('calorias')->nullable();
            $table->integer('stock_disponible')->nullable()->default(0);
            $table->decimal('precio_unitario', 10);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('viandas');
    }
};
