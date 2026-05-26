<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asesor_sesiones', function (Blueprint $table) {
            $table->id();
            $table->integer('asesor_id');
            $table->integer('ventanilla_id');
            $table->enum('turno', ['manana', 'tarde']);
            $table->enum('estado', ['activo', 'cerrado'])->default('activo');
            $table->timestamp('inicio_sesion')->useCurrent();
            $table->timestamp('fin_sesion')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asesor_sesiones');
    }
};
