<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipo_vehiculo', function (Blueprint $table) {
            $table->id('id_tipo_vehiculo');
            $table->unsignedBigInteger('id_tipo_unidad');
            $table->string('nombre', 50);
            $table->timestamps();

            $table->foreign('id_tipo_unidad')->references('id_tipo_unidad')->on('tipo_unidad')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tipo_vehiculo');
    }
};
