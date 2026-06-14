<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            $table->string('tipo');
            $table->string('modelo');
            $table->decimal('precio', 12, 2);
            $table->string('colorPrincipal');
            $table->string('colorTejido', 50);
            $table->string('colorCordon1')->nullable();
            $table->string('colorCordon2')->nullable();
            $table->string('colorSogaRienda')->nullable();
            $table->string('colorManzanos')->nullable();
            $table->string('colorCoronas')->nullable();
            $table->text('observaciones')->nullable();
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
