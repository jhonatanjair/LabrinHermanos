<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conductor', function (Blueprint $table) {
            $table->id('id_conductor');

            // ⚠️ Cambiado: ahora DNI es archivo PDF
            $table->string('dni')->nullable();  // PDF

            $table->string('nombre', 100)->nullable();
            $table->date('fecha_nacimiento')->nullable();
            $table->string('telefono', 20)->nullable();

            // PDFs
            $table->string('licencia')->nullable();
            $table->string('sctr')->nullable();

            // ⚠️ Cambiado: Record también archivo PDF
            $table->string('record_conductor')->nullable();  // PDF

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conductor');
    }
};
