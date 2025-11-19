<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('viaje', function (Blueprint $table) {
            $table->id('id_viaje');
            $table->unsignedBigInteger('id_vehiculo');
            $table->unsignedBigInteger('id_conductor');
            $table->date('fecha')->nullable();
            $table->string('punto_partida', 100)->nullable();
            $table->string('punto_llegada', 100)->nullable();
            $table->decimal('horas_viaje', 5, 2)->nullable();
            $table->decimal('costo_viaje', 10, 2)->nullable();
            $table->integer('numero_viajes')->nullable();
            $table->string('placa_unidad', 20)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('id_vehiculo')->references('id_vehiculo')->on('vehiculo')->onDelete('cascade');
            $table->foreign('id_conductor')->references('id_conductor')->on('conductor')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('viaje');
    }
};
