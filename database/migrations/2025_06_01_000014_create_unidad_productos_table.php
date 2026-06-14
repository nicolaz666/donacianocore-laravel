<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unidad_productos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos')->cascadeOnDelete();
            $table->foreignId('venta_id')->nullable()->constrained('ventas')->cascadeOnDelete();
            $table->string('numeroSerie', 100)->nullable()->unique();
            $table->string('estado', 10);
            $table->timestamp('fechaCreacion')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unidad_productos');
    }
};
