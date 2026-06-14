<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('direcciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes')->cascadeOnDelete();
            $table->string('destinatario');
            $table->string('celular', 15)->nullable();
            $table->string('pais', 100);
            $table->string('departamento', 100);
            $table->string('ciudad', 100);
            $table->string('nomenclatura');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('direcciones');
    }
};
