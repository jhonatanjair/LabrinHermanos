<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('valorizacion', function (Blueprint $table) {
            $table->id('id_valorizacion');
            $table->unsignedBigInteger('id_tipo_unidad');
            $table->unsignedBigInteger('id_tipo_vehiculo');
            $table->unsignedBigInteger('id_vehiculo');
            $table->string('actividad', 100)->nullable();
            $table->string('ruta', 100)->nullable();
            $table->date('fecha')->nullable();
            $table->integer('total_viaje')->default(0);
            $table->decimal('precio_unitario', 10, 2)->default(0);
            $table->decimal('total_general', 10, 2)->default(0);
            $table->timestamps();

            // Relaciones foráneas
            $table->foreign('id_tipo_unidad')
                ->references('id_tipo_unidad')
                ->on('tipo_unidad')
                ->onDelete('cascade');

            $table->foreign('id_tipo_vehiculo')
                ->references('id_tipo_vehiculo')
                ->on('tipo_vehiculo')
                ->onDelete('cascade');

            $table->foreign('id_vehiculo')
                ->references('id_vehiculo')
                ->on('vehiculo')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('valorizacion');
    }
};
