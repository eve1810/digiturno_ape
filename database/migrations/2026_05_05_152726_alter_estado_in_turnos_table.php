<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    // Incluimos todos los valores existentes más 'espera' para no truncar datos
    DB::statement("ALTER TABLE turnos MODIFY COLUMN estado ENUM('esperando','en_atencion','atendido','cancelado','espera') NOT NULL DEFAULT 'espera'");
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('turnos', function (Blueprint $table) {
            //
        });
    }
};
