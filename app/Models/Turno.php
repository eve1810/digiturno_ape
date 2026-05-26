<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Turno extends Model
{
    protected $table = 'turnos';

    protected $fillable = [
        'tipo_poblacion_id', 'ventanilla_id', 'asesor_id',
        'codigo', 'tipo_documento', 'numero_documento', 'numero_telefono',
        'estado', 'llamado_at', 'atendido_at',
        'inicio_atencion', 'fin_atencion', 'duracion_segundos', 'no_presentado_at',
    ];

    protected $casts = [
        'llamado_at'      => 'datetime',
        'atendido_at'     => 'datetime',
        'inicio_atencion' => 'datetime',
        'fin_atencion'    => 'datetime',
    ];

    public function tipoPoblacion()
    {
        return $this->belongsTo(TipoPoblacion::class, 'tipo_poblacion_id');
    }

    public function asesor()
    {
        return $this->belongsTo(Asesor::class, 'asesor_id', 'id');
    }
}
