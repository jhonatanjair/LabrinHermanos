<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('documento', function (Blueprint $table) {
            $table->id('id_documento');
            $table->unsignedBigInteger('id_vehiculo');
            $table->enum('tipo', ['SOAT','Tarjeta de Propiedad','Tarjeta de Circulacion','Revision Tecnica','Seguro','Combustible']);
            $table->date('fecha')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->text('observaciones')->nullable();
            $table->string('archivo', 255)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->decimal('galon', 10, 2)->nullable();
            $table->decimal('precio', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('id_vehiculo')->references('id_vehiculo')->on('vehiculo')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('documento');
    }
};
