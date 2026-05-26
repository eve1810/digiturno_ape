<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asesor_pausas', function (Blueprint $table) {
            $table->id();
            $table->integer('asesor_id');
            $table->enum('motivo', ['bano', 'descanso', 'otro']);
            $table->string('motivo_detalle', 100)->nullable();
            $table->timestamp('inicio_pausa')->useCurrent();
            $table->timestamp('fin_pausa')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asesor_pausas');
    }
};
