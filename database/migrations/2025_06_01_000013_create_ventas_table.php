<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ventas', function (Blueprint $table) {
            $table->id();
            $table->decimal('total', 12, 2);
            $table->timestamp('fecha_venta')->useCurrent();
            $table->timestamp('fecha_entrega_estimada');
            $table->timestamp('fecha_entrega_real')->nullable();
            $table->string('estado', 20)->default('pendiente');
            $table->boolean('is_pagado')->default(false);
            $table->timestamp('fecha_cancelacion')->nullable();
            $table->text('motivo_cancelacion')->nullable();
            $table->text('comentarios')->nullable();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
