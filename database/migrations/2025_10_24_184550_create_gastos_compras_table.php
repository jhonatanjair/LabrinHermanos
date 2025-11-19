<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('gastos_compras', function (Blueprint $table) {
            $table->id('id_gasto');
            $table->enum('tipo', ['Gasto','Compra']);
            $table->text('descripcion')->nullable();
            $table->string('comprobante', 50)->nullable();
            $table->decimal('monto', 10, 2)->nullable();
            $table->date('fecha_registro')->nullable();
            $table->string('estado', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('gastos_compras');
    }
};
