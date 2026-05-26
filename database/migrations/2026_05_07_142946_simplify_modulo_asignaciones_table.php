<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Limpiar datos existentes y reconstruir la tabla sin turno
        DB::statement('SET FOREIGN_KEY_CHECKS=0');
        Schema::dropIfExists('modulo_asignaciones');
        DB::statement('SET FOREIGN_KEY_CHECKS=1');

        Schema::create('modulo_asignaciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ventanilla_id')->unique();
            $table->unsignedBigInteger('asesor_id')->nullable();
            $table->timestamps();

            $table->foreign('ventanilla_id')->references('id')->on('ventanillas')->onDelete('cascade');
            $table->foreign('asesor_id')->references('id')->on('asesors')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modulo_asignaciones');
    }
};
