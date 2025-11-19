<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venta', function (Blueprint $table) {
            $table->id('id_venta');
            $table->string('producto', 100);
            $table->integer('cantidad');
            $table->decimal('precio', 10, 2);
            $table->decimal('igv', 10, 2)->nullable();
            $table->decimal('total', 10, 2);
            $table->date('fecha_venta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venta');
    }
};
