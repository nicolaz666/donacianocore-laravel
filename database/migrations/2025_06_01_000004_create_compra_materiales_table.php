<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compra_materiales', function (Blueprint $table) {
            $table->id();
            $table->decimal('total', 12, 2);
            $table->timestamp('fecha')->useCurrent();
            $table->foreignId('proveedor_id')->constrained('proveedores')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compra_materiales');
    }
};
