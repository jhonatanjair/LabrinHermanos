<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->id('ID_Usuario');
            $table->string('Nombre_Usuario', 50);
            $table->string('Correo', 100)->unique();
            $table->string('Contrasena', 100);
            $table->unsignedBigInteger('ID_Rol')->nullable();
            $table->foreign('ID_Rol')->references('ID_Rol')->on('rol')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario');
    }
};
