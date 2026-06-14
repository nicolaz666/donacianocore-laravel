<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abonos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_id')->constrained('ventas')->cascadeOnDelete();
            $table->timestamp('fecha_abono')->useCurrent();
            $table->decimal('monto_abonado', 12, 2);
            $table->string('metodo_pago', 50)->nullable();
            $table->text('comentario')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abonos');
    }
};
