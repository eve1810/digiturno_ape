<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Agregar 'llamado' al ENUM y conservar todos los valores existentes
        // para no truncar registros previos
        DB::statement("ALTER TABLE turnos MODIFY COLUMN estado ENUM('espera','llamado','atendido','cancelado','esperando','en_atencion') NOT NULL DEFAULT 'espera'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE turnos MODIFY COLUMN estado ENUM('esperando','en_atencion','atendido','cancelado','espera') NOT NULL DEFAULT 'esperando'");
    }
};
