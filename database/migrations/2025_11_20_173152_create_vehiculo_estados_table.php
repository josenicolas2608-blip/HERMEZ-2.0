<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehiculo_estados', function (Blueprint $table) {
            $table->id();

            // Vehículo al que pertenece el estado
            $table->unsignedBigInteger('vehiculo_id');
            $table->foreign('vehiculo_id')
                ->references('id')->on('vehiculos')
                ->onDelete('cascade');

            // Estado del vehículo
            $table->enum('estado', ['vacio', 'medio', 'lleno']);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculo_estados');
    }
};
