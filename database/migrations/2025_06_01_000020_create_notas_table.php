<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('descripcion', 500)->nullable();
            $table->text('contenido');
            $table->boolean('publicado')->default(true);
            $table->timestamp('fecha_publicacion')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas');
    }
};
