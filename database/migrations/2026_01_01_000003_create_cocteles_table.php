<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cocteles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100)->unique();
            $table->decimal('precio', 6, 2);
            $table->timestamps();
        });

        // Tabla pivote de la relación N:M cócteles <-> productos.
        // Además de las dos claves guarda un dato propio: los ml de cada ingrediente.
        Schema::create('coctel_producto', function (Blueprint $table) {
            $table->foreignId('coctel_id')->constrained('cocteles')->cascadeOnDelete();
            $table->foreignId('producto_id')->constrained('productos')->restrictOnDelete();
            $table->unsignedSmallInteger('cantidad_ml');
            $table->primary(['coctel_id', 'producto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coctel_producto');
        Schema::dropIfExists('cocteles');
    }
};
