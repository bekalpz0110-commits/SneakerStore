<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sneakers', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('marca');
            $table->string('categoria');
            $table->decimal('precio', 10, 2); // Permite precios como 4699.00
            $table->integer('stock');
            $table->string('talla');
            $table->string('color');
            $table->text('descripcion')->nullable(); // Nullable por si no quieres poner descripción
            $table->string('imagen');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sneakers');
    }
};