<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsesorPausa extends Model
{
    protected $table = 'asesor_pausas';

    protected $fillable = ['asesor_id', 'motivo', 'motivo_detalle', 'inicio_pausa', 'fin_pausa'];

    protected $casts = [
        'inicio_pausa' => 'datetime',
        'fin_pausa'    => 'datetime',
    ];
}
