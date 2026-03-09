<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lineas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_linea');
            $table->text('descripcion')->nullable();
            $table->text('ruta')->nullable(); // Coordenadas o descripción de la ruta
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lineas');
    }
};
