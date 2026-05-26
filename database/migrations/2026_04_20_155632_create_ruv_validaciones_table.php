<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ruv_validaciones', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_documento', 5);
            $table->string('numero_documento', 20);
            $table->enum('resultado', ['validado', 'no_registrado', 'error_conexion']);
            $table->string('mensaje', 255)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ruv_validaciones');
    }
};
