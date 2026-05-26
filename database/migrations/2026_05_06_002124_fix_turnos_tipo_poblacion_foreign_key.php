<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // La FK apuntaba a 'tipo_poblacions' (tabla vacía generada por Laravel)
        // en lugar de 'tipos_poblacion' (tabla real con datos).
        // Eliminamos la FK incorrecta y la recreamos apuntando a la tabla correcta.
        DB::statement('ALTER TABLE turnos DROP FOREIGN KEY turnos_tipo_poblacion_id_foreign');
        DB::statement('ALTER TABLE turnos ADD CONSTRAINT turnos_tipo_poblacion_id_foreign FOREIGN KEY (tipo_poblacion_id) REFERENCES tipos_poblacion(id)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE turnos DROP FOREIGN KEY turnos_tipo_poblacion_id_foreign');
        DB::statement('ALTER TABLE turnos ADD CONSTRAINT turnos_tipo_poblacion_id_foreign FOREIGN KEY (tipo_poblacion_id) REFERENCES tipo_poblacions(id)');
    }
};
