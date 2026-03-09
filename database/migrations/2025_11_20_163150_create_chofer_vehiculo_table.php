<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chofer_vehiculo', function (Blueprint $table) {
            $table->id();

            // Relación con chofer (tabla users)
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id')->on('users')
                ->onDelete('cascade');

            // Relación con vehiculo
            $table->unsignedBigInteger('vehiculo_id');
            $table->foreign('vehiculo_id')
                ->references('id')->on('vehiculos')
                ->onDelete('cascade');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chofer_vehiculo');
    }
};
