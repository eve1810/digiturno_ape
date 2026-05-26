<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            if (!Schema::hasColumn('turnos', 'inicio_atencion')) {
                $table->timestamp('inicio_atencion')->nullable();
            }
            if (!Schema::hasColumn('turnos', 'fin_atencion')) {
                $table->timestamp('fin_atencion')->nullable();
            }
            if (!Schema::hasColumn('turnos', 'duracion_segundos')) {
                $table->integer('duracion_segundos')->nullable();
            }
            if (!Schema::hasColumn('turnos', 'no_presentado_at')) {
                $table->string('no_presentado_at')->nullable();
            }
            if (!Schema::hasColumn('turnos', 'atendido_at')) {
                $table->string('atendido_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            $table->dropColumn(['inicio_atencion','fin_atencion','duracion_segundos','no_presentado_at','atendido_at']);
        });
    }
};
