<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('empleado', function (Blueprint $table) {
            $table->id('id_empleado');
            $table->string('nombre_empleado', 100)->nullable();
            $table->string('cargo', 50)->nullable();
            $table->string('area', 50)->nullable();
            $table->char('dni', 8)->nullable();
            $table->decimal('sueldo', 10, 2)->nullable();
            $table->string('fecha_pago', 50)->nullable();
            $table->string('aporte', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('empleado');
    }
};
