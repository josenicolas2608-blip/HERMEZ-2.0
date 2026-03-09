<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reportes', function (Blueprint $table) {
            $table->id();

            // Usuario que generó el reporte
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // Descripción del reporte
            $table->string('descripcion')->nullable();

            // Coordenadas en formato JSON (latitude, longitude)
            $table->json('coordenadas')->nullable();

            // Columna para validación del reporte
            $table->boolean('validado')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reportes');
    }
};
