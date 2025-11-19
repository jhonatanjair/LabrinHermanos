<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mantenimiento', function (Blueprint $table) {
            $table->id('id_mantenimiento');
            $table->unsignedBigInteger('id_vehiculo');
            $table->unsignedBigInteger('id_proveedor')->nullable();
            $table->enum('tipo', ['Preventivo', 'Correctivo']);
            $table->date('fecha')->nullable();
            $table->text('descripcion')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->foreign('id_vehiculo')->references('id_vehiculo')->on('vehiculo')->onDelete('cascade');
            $table->foreign('id_proveedor')->references('id_proveedor')->on('proveedor')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mantenimiento');
    }
};
