<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('descripcion');
            $table->string('color', 50);
            $table->decimal('precio', 12, 2);
            $table->integer('stock');
            $table->foreignId('categoria_id')->constrained('categorias')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materiales');
    }
};
