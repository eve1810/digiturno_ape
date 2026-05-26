<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesor_sesiones', function (Blueprint $table) {
            if (!Schema::hasColumn('asesor_sesiones', 'asesor_id')) {
                $table->integer('asesor_id')->after('id');
                $table->integer('ventanilla_id')->after('asesor_id');
                $table->enum('turno', ['manana', 'tarde'])->after('ventanilla_id');
                $table->enum('estado', ['activo', 'cerrado'])->default('activo')->after('turno');
                $table->timestamp('inicio_sesion')->useCurrent()->after('estado');
                $table->timestamp('fin_sesion')->nullable()->after('inicio_sesion');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesor_sesiones', function (Blueprint $table) {
            $table->dropColumn(['asesor_id', 'ventanilla_id', 'turno', 'estado', 'inicio_sesion', 'fin_sesion']);
        });
    }
};
