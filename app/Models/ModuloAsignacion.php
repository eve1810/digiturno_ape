<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModuloAsignacion extends Model
{
    protected $table = 'modulo_asignaciones';

    protected $fillable = ['ventanilla_id', 'asesor_id'];

    public function ventanilla()
    {
        return $this->belongsTo(Ventanilla::class, 'ventanilla_id');
    }

    public function asesor()
    {
        return $this->belongsTo(Asesor::class, 'asesor_id');
    }
}
