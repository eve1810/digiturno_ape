<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AsesorSesion extends Model
{
    protected $table = 'asesor_sesiones';

    protected $fillable = [
        'asesor_id', 'ventanilla_id', 'turno', 'estado', 'inicio_sesion', 'fin_sesion',
    ];

    protected $casts = [
        'inicio_sesion' => 'datetime',
        'fin_sesion'    => 'datetime',
    ];

    public function asesor()
    {
        return $this->belongsTo(Asesor::class, 'asesor_id', 'id');
    }

    public function ventanilla()
    {
        return $this->belongsTo(Ventanilla::class, 'ventanilla_id');
    }
}
