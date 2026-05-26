<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('asesors', function (Blueprint $table) {
            if (!Schema::hasColumn('asesors', 'ase_correo')) {
                $table->string('ase_correo')->unique()->nullable()->after('ase_estado');
            }
            if (!Schema::hasColumn('asesors', 'ase_password')) {
                $table->string('ase_password')->nullable()->after('ase_correo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('asesors', function (Blueprint $table) {
            $table->dropColumn(['ase_correo', 'ase_password']);
        });
    }
};
