<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('combustible', function (Blueprint $table) {
            $table->id('id_combustible');
            $table->unsignedBigInteger('id_vehiculo');
            $table->date('fecha')->nullable();
            $table->decimal('cantidad_galones', 10, 2)->nullable();
            $table->decimal('costo_galon', 10, 2)->nullable();
            $table->decimal('total', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('id_vehiculo')
                ->references('id_vehiculo')
                ->on('vehiculo')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('combustible');
    }
};
