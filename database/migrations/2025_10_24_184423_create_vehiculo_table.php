<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vehiculo', function (Blueprint $table) {
            $table->id('id_vehiculo');
            $table->string('placa', 20)->unique();
            $table->string('marca', 50)->nullable();
            $table->string('modelo', 50)->nullable();
            $table->year('anio_fabricacion')->nullable();
            $table->unsignedBigInteger('id_tipo_unidad');
            $table->unsignedBigInteger('id_tipo_vehiculo');
            $table->integer('cantidad_asientos')->nullable();
            $table->decimal('cantidad_toneladas', 10, 2)->nullable();
            $table->enum('estado', ['activo', 'fuera de servicio', 'en mantenimiento'])->default('activo');
            $table->timestamps();

            $table->foreign('id_tipo_unidad') ->references('id_tipo_unidad') ->on('tipo_unidad')->onDelete('cascade');
            $table->foreign('id_tipo_vehiculo')->references('id_tipo_vehiculo')->on('tipo_vehiculo')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehiculo');
    }
};
