<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modulo_asignaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ventanilla_id');
            $table->enum('turno', ['manana', 'tarde']);
            $table->unsignedBigInteger('asesor_id')->nullable();
            $table->timestamps();

            // Cada módulo solo puede tener un asesor por turno
            $table->unique(['ventanilla_id', 'turno']);

            $table->foreign('ventanilla_id')->references('id')->on('ventanillas')->onDelete('cascade');
            $table->foreign('asesor_id')->references('id')->on('asesors')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modulo_asignaciones');
    }
};
