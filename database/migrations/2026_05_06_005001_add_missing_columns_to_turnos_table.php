<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            // Columna llamado_at faltante
            if (!Schema::hasColumn('turnos', 'llamado_at')) {
                $table->timestamp('llamado_at')->nullable()->after('estado');
            }
        });

        // Corregir no_presentado_at de varchar a timestamp nullable
        DB::statement("ALTER TABLE turnos MODIFY COLUMN no_presentado_at TIMESTAMP NULL DEFAULT NULL");
        DB::statement("ALTER TABLE turnos MODIFY COLUMN atendido_at TIMESTAMP NULL DEFAULT NULL");
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropColumn('llamado_at');
        });
    }
};
