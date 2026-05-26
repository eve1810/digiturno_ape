<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Agregar 'completo' al ENUM turno de asesor_sesiones
        DB::statement("ALTER TABLE asesor_sesiones MODIFY COLUMN turno ENUM('manana','tarde','completo') NOT NULL DEFAULT 'completo'");

        // 2. Cerrar sesiones activas huérfanas (sesión 7 quedó abierta)
        DB::statement("UPDATE asesor_sesiones SET estado='cerrado', fin_sesion=NOW() WHERE estado='activo'");

        // 3. Corregir duracion_segundos negativos — recalcular desde inicio_atencion y fin_atencion
        DB::statement("
            UPDATE turnos
            SET duracion_segundos = TIMESTAMPDIFF(SECOND, inicio_atencion, fin_atencion)
            WHERE inicio_atencion IS NOT NULL
              AND fin_atencion IS NOT NULL
              AND (duracion_segundos IS NULL OR duracion_segundos < 0)
        ");

        // 4. Agregar persona_id a asesors si no existe (para compatibilidad con el modelo)
        if (!Schema::hasColumn('asesors', 'persona_id')) {
            Schema::table('asesors', function (Blueprint $table) {
                $table->string('persona_id')->nullable()->after('ase_password');
            });
        }
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE asesor_sesiones MODIFY COLUMN turno ENUM('manana','tarde') NOT NULL");
    }
};
