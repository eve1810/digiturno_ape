<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar 'completo' al ENUM de jornada y hacerlo el valor por defecto
        DB::statement("ALTER TABLE asesors MODIFY COLUMN jornada ENUM('manana','tarde','completo') NOT NULL DEFAULT 'completo'");

        // Actualizar asesores existentes a 'completo'
        DB::statement("UPDATE asesors SET jornada = 'completo'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE asesors MODIFY COLUMN jornada ENUM('manana','tarde') NOT NULL DEFAULT 'manana'");
    }
};
