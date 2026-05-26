<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesors', function (Blueprint $table) {
            if (!Schema::hasColumn('asesors', 'ase_estado')) {
                $table->enum('ase_estado', ['disponible', 'ocupado', 'inactivo'])
                      ->default('inactivo');
            }
            if (!Schema::hasColumn('asesors', 'ventanilla_id')) {
                $table->integer('ventanilla_id')->unsigned()->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesors', function (Blueprint $table) {
            $table->dropColumn(['ase_estado', 'ventanilla_id']);
        });
    }
};
