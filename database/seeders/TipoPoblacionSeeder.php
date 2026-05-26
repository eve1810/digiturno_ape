<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TipoPoblacionSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('tipos_poblacion')->insertOrIgnore([
            [
                'nombre'      => 'Atención General',
                'prefijo'     => 'G',
                'descripcion' => 'Atención para ciudadanos en general',
                'activo'      => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Atención Empresario',
                'prefijo'     => 'E',
                'descripcion' => 'Atención para empresarios y emprendedores',
                'activo'      => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Atención Víctimas',
                'prefijo'     => 'V',
                'descripcion' => 'Atención para población víctima del conflicto (requiere verificación RUV)',
                'activo'      => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
            [
                'nombre'      => 'Población Prioritaria',
                'prefijo'     => 'P',
                'descripcion' => 'Atención preferencial: personas con discapacidad, mujeres embarazadas, adultos mayores y madres lactantes',
                'activo'      => 1,
                'created_at'  => $now,
                'updated_at'  => $now,
            ],
        ]);
    }
}
