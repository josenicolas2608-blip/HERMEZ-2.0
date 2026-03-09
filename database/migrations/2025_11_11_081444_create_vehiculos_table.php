<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up()
{
    Schema::create('vehiculos', function (Blueprint $table) {
        $table->id();
        $table->string('placa');
        $table->string('tipo');
        $table->foreignId('linea_id')->constrained()->onDelete('cascade');
        $table->string('fotografia')->nullable(); 
        $table->string('color')->nullable();      

        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('vehiculos');
    }
};
