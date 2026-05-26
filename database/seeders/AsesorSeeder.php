<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AsesorSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // Módulos de atención
        DB::table('ventanillas')->insertOrIgnore([
            ['nombre' => 'Módulo 01', 'numero' => 1, 'activa' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Módulo 02', 'numero' => 2, 'activa' => 1, 'created_at' => $now, 'updated_at' => $now],
            ['nombre' => 'Módulo 03', 'numero' => 3, 'activa' => 1, 'created_at' => $now, 'updated_at' => $now],
        ]);

        // Asesor de prueba
        DB::table('asesors')->insertOrIgnore([
            [
                'nombre'       => 'Asesor Demo',
                'documento'    => '12345678',
                'ase_correo'   => 'asesor@ape.gov.co',
                'ase_password' => Hash::make('asesor123'),
                'ase_estado'   => 'inactivo',
                'jornada'      => 'completo',
                'activo'       => 1,
                'created_at'   => $now,
                'updated_at'   => $now,
            ],
        ]);
    }
}
