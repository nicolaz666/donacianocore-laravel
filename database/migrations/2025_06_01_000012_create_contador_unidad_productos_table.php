<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contador_unidad_productos', function (Blueprint $table) {
            $table->id();
            $table->integer('contador')->default(0);
            $table->date('fecha');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contador_unidad_productos');
    }
};
